<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadFileRequest;
use App\Jobs\ProcessDocumentAI;
use App\Models\Upload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    /**
     * Upload a paystub file
     */
    public function upload(UploadFileRequest $request): JsonResponse
    {
        $file = $request->file('file');
        
        // Generate unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Store file
        $path = $file->storeAs('uploads', $filename, 'local');
        
        // Create upload record
        $upload = Upload::create([
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => 'uploaded',
        ]);
        
        // Dispatch processing job
        ProcessDocumentAI::dispatch($upload);
        
        return response()->json([
            'message' => 'File uploaded successfully',
            'upload' => $upload,
        ], 201);
    }

    /**
     * Get upload status and results
     */
    public function show(Upload $upload): JsonResponse
    {
        return response()->json([
            'upload' => $upload,
        ]);
    }

    /**
     * Approve an upload
     */
    public function approve(Upload $upload): JsonResponse
    {
        if ($upload->status !== 'completed') {
            return response()->json([
                'message' => 'Upload must be completed before approval',
            ], 400);
        }

        $upload->update([
            'approved' => true,
            'approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Upload approved successfully',
            'upload' => $upload,
        ]);
    }

    /**
     * List all uploads
     */
    public function index(): JsonResponse
    {
        $uploads = Upload::orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($uploads);
    }

    /**
     * Delete an upload
     */
    public function destroy(Upload $upload): JsonResponse
    {
        // Delete file from storage
        if (Storage::exists($upload->file_path)) {
            Storage::delete($upload->file_path);
        }

        // Delete record
        $upload->delete();

        return response()->json([
            'message' => 'Upload deleted successfully',
        ]);
    }
}
