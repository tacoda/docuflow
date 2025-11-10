<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'filename',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'status',
        'extracted_data',
        'summary',
        'approved',
        'processed_at',
        'approved_at',
    ];

    protected $casts = [
        'extracted_data' => 'array',
        'file_size' => 'integer',
        'approved' => 'boolean',
        'processed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];
}
