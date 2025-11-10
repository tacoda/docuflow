<?php

namespace App\Services;

use Google\Cloud\DocumentAI\V1\Document\Page\FormField;
use Google\Cloud\DocumentAI\V1\DocumentProcessorServiceClient;
use Google\Cloud\DocumentAI\V1\RawDocument;
use Illuminate\Support\Facades\Log;

class DocumentAIService
{
    private DocumentProcessorServiceClient $client;
    private string $projectId;
    private string $location;
    private string $processorId;

    public function __construct()
    {
        $keyPath = config('services.google.credentials_path');
        
        if ($keyPath && file_exists($keyPath)) {
            $this->client = new DocumentProcessorServiceClient([
                'credentials' => $keyPath,
            ]);
        } else {
            // Will use default application credentials
            $this->client = new DocumentProcessorServiceClient();
        }

        $this->projectId = config('services.google.project_id');
        $this->location = config('services.google.document_ai.location', 'us');
        $this->processorId = config('services.google.document_ai.processor_id');
    }

    /**
     * Process a paystub document and extract structured data
     */
    public function processPaystub(string $filePath, string $mimeType): array
    {
        try {
            $content = file_get_contents($filePath);
            
            $rawDocument = new RawDocument([
                'content' => $content,
                'mime_type' => $mimeType,
            ]);

            $name = $this->client->processorName(
                $this->projectId,
                $this->location,
                $this->processorId
            );

            $response = $this->client->processDocument($name, [
                'rawDocument' => $rawDocument,
            ]);

            $document = $response->getDocument();
            
            return $this->extractPaystubData($document);
        } catch (\Exception $e) {
            Log::error('Document AI processing failed', [
                'error' => $e->getMessage(),
                'file' => $filePath,
            ]);
            
            throw $e;
        }
    }

    /**
     * Extract and structure paystub-specific data
     */
    private function extractPaystubData($document): array
    {
        $data = [
            'employee' => [],
            'employer' => [],
            'pay_period' => [],
            'earnings' => [],
            'deductions' => [],
            'totals' => [],
            'raw_text' => $document->getText(),
        ];

        // Extract form fields
        foreach ($document->getPages() as $page) {
            foreach ($page->getFormFields() as $field) {
                $fieldName = $this->getFieldText($field->getFieldName(), $document);
                $fieldValue = $this->getFieldText($field->getFieldValue(), $document);
                
                $this->categorizeField($fieldName, $fieldValue, $data);
            }
        }

        // Extract tables for earnings and deductions
        foreach ($document->getPages() as $page) {
            foreach ($page->getTables() as $table) {
                $tableData = $this->extractTableData($table, $document);
                
                if ($this->isEarningsTable($tableData)) {
                    $data['earnings'] = array_merge($data['earnings'], $tableData);
                } elseif ($this->isDeductionsTable($tableData)) {
                    $data['deductions'] = array_merge($data['deductions'], $tableData);
                }
            }
        }

        return $data;
    }

    /**
     * Get text from a field segment
     */
    private function getFieldText($field, $document): string
    {
        if (!$field || !$field->getTextAnchor()) {
            return '';
        }

        $text = '';
        foreach ($field->getTextAnchor()->getTextSegments() as $segment) {
            $startIndex = $segment->getStartIndex();
            $endIndex = $segment->getEndIndex();
            $text .= substr($document->getText(), $startIndex, $endIndex - $startIndex);
        }

        return trim($text);
    }

    /**
     * Categorize extracted field into appropriate data structure
     */
    private function categorizeField(string $fieldName, string $fieldValue, array &$data): void
    {
        $lowerName = strtolower($fieldName);

        // Employee information
        if (str_contains($lowerName, 'employee name') || str_contains($lowerName, 'name')) {
            $data['employee']['name'] = $fieldValue;
        } elseif (str_contains($lowerName, 'employee id') || str_contains($lowerName, 'emp id')) {
            $data['employee']['id'] = $fieldValue;
        }
        // Employer information
        elseif (str_contains($lowerName, 'employer') || str_contains($lowerName, 'company')) {
            $data['employer']['name'] = $fieldValue;
        }
        // Pay period
        elseif (str_contains($lowerName, 'pay period') || str_contains($lowerName, 'period')) {
            $data['pay_period']['period'] = $fieldValue;
        } elseif (str_contains($lowerName, 'pay date') || str_contains($lowerName, 'date')) {
            $data['pay_period']['pay_date'] = $fieldValue;
        }
        // Totals
        elseif (str_contains($lowerName, 'gross pay') || str_contains($lowerName, 'gross')) {
            $data['totals']['gross_pay'] = $this->parseAmount($fieldValue);
        } elseif (str_contains($lowerName, 'net pay') || str_contains($lowerName, 'net')) {
            $data['totals']['net_pay'] = $this->parseAmount($fieldValue);
        } elseif (str_contains($lowerName, 'total deduction')) {
            $data['totals']['total_deductions'] = $this->parseAmount($fieldValue);
        }
    }

    /**
     * Extract data from a table structure
     */
    private function extractTableData($table, $document): array
    {
        $tableData = [];
        
        foreach ($table->getBodyRows() as $row) {
            $rowData = [];
            foreach ($row->getCells() as $cell) {
                $rowData[] = $this->getFieldText($cell, $document);
            }
            $tableData[] = $rowData;
        }

        return $tableData;
    }

    /**
     * Determine if table contains earnings data
     */
    private function isEarningsTable(array $tableData): bool
    {
        if (empty($tableData)) {
            return false;
        }

        $firstRow = strtolower(implode(' ', $tableData[0] ?? []));
        return str_contains($firstRow, 'earning') || 
               str_contains($firstRow, 'hours') || 
               str_contains($firstRow, 'rate');
    }

    /**
     * Determine if table contains deductions data
     */
    private function isDeductionsTable(array $tableData): bool
    {
        if (empty($tableData)) {
            return false;
        }

        $firstRow = strtolower(implode(' ', $tableData[0] ?? []));
        return str_contains($firstRow, 'deduction') || 
               str_contains($firstRow, 'tax') || 
               str_contains($firstRow, 'withhold');
    }

    /**
     * Parse monetary amount from string
     */
    private function parseAmount(string $value): ?float
    {
        // Remove currency symbols and commas
        $cleaned = preg_replace('/[^\d.-]/', '', $value);
        
        return $cleaned !== '' ? (float) $cleaned : null;
    }

    /**
     * Generate a human-readable summary from extracted data
     */
    public function generateSummary(array $extractedData): string
    {
        $summary = [];

        if (!empty($extractedData['employee']['name'])) {
            $summary[] = "Employee: {$extractedData['employee']['name']}";
        }

        if (!empty($extractedData['employer']['name'])) {
            $summary[] = "Employer: {$extractedData['employer']['name']}";
        }

        if (!empty($extractedData['pay_period']['period'])) {
            $summary[] = "Pay Period: {$extractedData['pay_period']['period']}";
        }

        if (!empty($extractedData['pay_period']['pay_date'])) {
            $summary[] = "Pay Date: {$extractedData['pay_period']['pay_date']}";
        }

        if (isset($extractedData['totals']['gross_pay'])) {
            $summary[] = "Gross Pay: $" . number_format($extractedData['totals']['gross_pay'], 2);
        }

        if (isset($extractedData['totals']['total_deductions'])) {
            $summary[] = "Total Deductions: $" . number_format($extractedData['totals']['total_deductions'], 2);
        }

        if (isset($extractedData['totals']['net_pay'])) {
            $summary[] = "Net Pay: $" . number_format($extractedData['totals']['net_pay'], 2);
        }

        if (!empty($extractedData['deductions'])) {
            $summary[] = "\nDeductions (" . count($extractedData['deductions']) . " items)";
        }

        if (!empty($extractedData['earnings'])) {
            $summary[] = "Earnings (" . count($extractedData['earnings']) . " items)";
        }

        return implode("\n", $summary);
    }
}
