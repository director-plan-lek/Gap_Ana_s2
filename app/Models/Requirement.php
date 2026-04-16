<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Requirement extends Model
{
    use HasFactory;

    protected $fillable = ['criterion_id', 'code', 'description', 'sort_order'];

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }
}
