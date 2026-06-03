<?php

namespace App\Models;

use Database\Factories\BedTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class BedType extends Model
{
    /** @use HasFactory<BedTypeFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'code',
        'name',
        'description',
        'capacity',
        'dimensions',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }
}
