<?php

namespace App\Models;

use Database\Factories\HousekeepingChecklistFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class HousekeepingChecklist extends Model
{
    /** @use HasFactory<HousekeepingChecklistFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'name',
        'description',
        'items',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'json',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }
}
