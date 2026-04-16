<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewRequest extends Model
{
    use HasFactory;

    protected $fillable = ['assessment_id', 'gap_detail_id', 'requested_by', 'status', 'message'];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function gapDetail(): BelongsTo
    {
        return $this->belongsTo(GapDetail::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ReviewResponse::class);
    }
}
