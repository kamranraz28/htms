<?php

namespace App\Models;

use Database\Factories\NotificationLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class NotificationLog extends Model
{
    /** @use HasFactory<NotificationLogFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'notifiable_type',
        'notifiable_id',
        'channel',
        'type',
        'subject',
        'content',
        'sent_at',
        'delivered_at',
        'failed_at',
        'failure_reason',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'failed_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
