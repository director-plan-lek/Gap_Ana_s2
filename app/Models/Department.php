<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['college_id', 'name', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::deleting(function (Department $department): void {
            $query = $department->programs();

            if ($department->isForceDeleting()) {
                $query->withTrashed()->get()->each->forceDelete();

                return;
            }

            $query->get()->each->delete();
        });

        static::restoring(function (Department $department): void {
            $department->programs()->onlyTrashed()->restore();
        });
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
