<?php

namespace App\Models;

use Database\Factories\CampaignAnalyticFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AuditableTrait;

class CampaignAnalytic extends Model
{
    /** @use HasFactory<CampaignAnalyticFactory> */
    use HasFactory, SoftDeletes, AuditableTrait;

    protected $fillable = [
        'campaign_id',
        'metric_name',
        'metric_value',
        'metric_date',
    ];

    protected function casts(): array
    {
        return [
            'metric_value' => 'decimal:2',
            'metric_date' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
