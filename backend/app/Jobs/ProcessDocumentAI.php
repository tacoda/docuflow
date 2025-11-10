<?php

namespace App\Jobs;

use App\Models\Upload;
use App\Services\DocumentAIService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessDocumentAI implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Upload $upload
    ) {}

    /**
     * Execute the job.
     */
    public function handle(DocumentAIService $documentAI): void
    {
        try {
            // Update status to processing
            $this->upload->update(['status' => 'processing']);

            // Get the file path
            $filePath = Storage::path($this->upload->file_path);

            // Process with Document AI
            $extractedData = $documentAI->processPaystub(
                $filePath,
                $this->upload->mime_type
            );

            // Generate summary
            $summary = $documentAI->generateSummary($extractedData);

            // Update upload with results
            $this->upload->update([
                'status' => 'completed',
                'extracted_data' => $extractedData,
                'summary' => $summary,
                'processed_at' => now(),
            ]);

            Log::info('Document AI processing completed', [
                'upload_id' => $this->upload->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Document AI processing failed', [
                'upload_id' => $this->upload->id,
                'error' => $e->getMessage(),
            ]);

            $this->upload->update(['status' => 'failed']);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        $this->upload->update(['status' => 'failed']);
        
        Log::error('Document AI job failed permanently', [
            'upload_id' => $this->upload->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
