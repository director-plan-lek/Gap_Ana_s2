<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalStep extends Model
{
    use HasFactory;

    protected $fillable = ['step_order', 'role', 'label'];

    public function approvals(): HasMany
    {
        return $this->hasMany(AssessmentApproval::class);
    }
}
