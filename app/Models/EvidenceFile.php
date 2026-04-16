<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenceFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'assessment_id',
        'gap_detail_id',
        'uploaded_by',
        'file_name',
        'drive_file_id',
        'drive_folder_id',
        'web_view_link',
        'mime_type',
        'size',
        'sha256',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function gapDetail(): BelongsTo
    {
        return $this->belongsTo(GapDetail::class);
    }
}
