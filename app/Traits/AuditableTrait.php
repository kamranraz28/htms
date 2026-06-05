<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

trait AuditableTrait
{
    private static array $columnCache = [];

    public static function bootAuditableTrait(): void
    {
        static::creating(function ($model) {
            if (auth()->check() && ! $model->isDirty('created_by') && $model->tableHasColumn('created_by')) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check() && $model->tableHasColumn('updated_by')) {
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

    protected function tableHasColumn(string $column): bool
    {
        $table = $this->getTable();
        if (! isset(self::$columnCache[$table])) {
            self::$columnCache[$table] = [];
        }
        if (! array_key_exists($column, self::$columnCache[$table])) {
            self::$columnCache[$table][$column] = Schema::hasColumn($table, $column);
        }
        return self::$columnCache[$table][$column];
    }
}
