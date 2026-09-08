<?php

namespace App\Models;

use App\Enums\AdsPlatform;
use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AdsReport extends Model
{
    use HasUuids, Sortable;

    protected $fillable = [
        'date',
        'ads_platform_name',
        'campaign_name',
        'cost',
        'revenue',
    ];

    protected $casts = [
        'report_date' => 'date',
        'ads_platform_name' => AdsPlatform::class,
        'cost' => 'integer',
        'revenue' => 'integer',
        'roas' => 'decimal:2',
    ];

    public function getFormattedCostAttribute()
    {
        return 'Rp ' . number_format($this->cost, 0, ',', '.');
    }

    public function getFormattedRevenueAttribute()
    {
        return 'Rp ' . number_format($this->revenue, 0, ',', '.');
    }

    public function getFormattedRoasAttribute()
    {
        return number_format($this->roas, 2, ',', '.') . 'x';
    }

    public function getFormattedReportDateAttribute()
    {
        return $this->report_date ? $this->report_date->format('d M Y') : '-';
    }

    /**
     * Scope for filtering AdsReport
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('campaign_name', 'like', "%{$search}%");
        });

        $query->when($filters['platform'] ?? null, function ($q, $platform) {
            if ($platformEnum = AdsPlatform::tryFrom($platform)) {
                $q->where('ads_platform_name', $platformEnum->value);
            }
        });

        if (!empty($filters['date_from'])) {
            $query->whereDate('report_date', '>=', $filters['date_from']);
            if (!empty($filters['date_to'])) {
                $query->whereDate('report_date', '<=', $filters['date_to']);
            }
        } elseif (!empty($filters['period']) && $filters['period'] !== 'all') {
            $period = $filters['period'];
            if ($period === 'today') {
                $query->whereDate('report_date', today());
            } elseif ($period === 'month') {
                $query->whereMonth('report_date', now()->month)->whereYear('report_date', now()->year);
            } elseif ($period === 'year') {
                $query->whereYear('report_date', now()->year);
            }
        }
    }
}
