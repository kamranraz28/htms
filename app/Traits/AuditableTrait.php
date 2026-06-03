<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait AuditableTrait
{
    public static function bootAuditableTrait(): void
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                if (! $model->isDirty('created_by')) {
                    $model->created_by = auth()->id();
                }
                if (! $model->isDirty('updated_by')) {
                    $model->updated_by = auth()->id();
                }
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', \App\Models\User::class), 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', \App\Models\User::class), 'updated_by');
    }
}
