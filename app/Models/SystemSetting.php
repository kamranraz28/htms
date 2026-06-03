<?php

namespace App\Models;

use Database\Factories\SystemSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\AuditableTrait;

class SystemSetting extends Model
{
    /** @use HasFactory<SystemSettingFactory> */
    use HasFactory, AuditableTrait;

    protected $fillable = [
        'key',
        'value',
        'group',
        'description',
        'is_editable',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'json',
            'is_editable' => 'boolean',
        ];
    }
}
