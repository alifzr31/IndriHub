<?php

namespace App\Models;

use App\Enums\SocialMediaPlatform;
use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SocialMediaReport extends Model
{
    use HasUuids, Sortable;

    // Cache the previous report to avoid N+1 queries when calling both new_followers and unfollowers accessors
    protected $previousReportResult = null;

    protected $fillable = [
        'report_date',
        'social_media_platform_name',
        'source',
        'audiences',
        'visitors',
        'uploads',
        'likes',
        'click_bio',
        'impressions',
    ];

    protected $casts = [
        'report_date' => 'date',
        'social_media_platform_name' => SocialMediaPlatform::class,
        'audiences' => 'integer',
        'visitors' => 'integer',
        'uploads' => 'integer',
        'likes' => 'integer',
        'click_bio' => 'integer',
        'impressions' => 'integer',
    ];

    protected $appends = ['ctr'];

    public function getCtrAttribute()
    {
        if ($this->impressions == 0) {
            return '0.00%';
        }

        $ctr = ($this->click_bio / $this->impressions) * 100;

        return number_format($ctr, 2, ',', '.') . '%';
    }

    public function getFormattedReportDateAttribute()
    {
        return $this->report_date ? $this->report_date->format('d M Y') : '-';
    }

    public function getFormattedAudiencesAttribute()
    {
        return number_format($this->audiences, 0, ',', '.');
    }

    public function getFormattedVisitorsAttribute()
    {
        return number_format($this->visitors, 0, ',', '.');
    }

    public function getFormattedUploadsAttribute()
    {
        return number_format($this->uploads, 0, ',', '.');
    }

    public function getFormattedLikesAttribute()
    {
        return number_format($this->likes, 0, ',', '.');
    }

    public function getFormattedClickBioAttribute()
    {
        return number_format($this->click_bio, 0, ',', '.');
    }

    public function getFormattedImpressionsAttribute()
    {
        return number_format($this->impressions, 0, ',', '.');
    }

    public function getFormattedNewFollowersAttribute()
    {
        $newFollowers = $this->new_followers;
        return $newFollowers !== null ? number_format($newFollowers, 0, ',', '.') : '-';
    }

    public function getFormattedUnfollowersAttribute()
    {
        $unfollowers = $this->unfollowers;
        return $unfollowers !== null ? number_format($unfollowers, 0, ',', '.') : '-';
    }

    protected function getPreviousReport()
    {
        if ($this->previousReportResult === null) {
            $this->previousReportResult = self::where('social_media_platform_name', $this->social_media_platform_name)
                ->where('report_date', '<', $this->report_date)
                ->orderBy('report_date', 'desc')
                ->first() ?? false;
        }

        return $this->previousReportResult !== false ? $this->previousReportResult : null;
    }

    public function getNewFollowersAttribute()
    {
        $prev = $this->getPreviousReport();
        if (!$prev) return null;

        $growth = $this->audiences - $prev->audiences;
        return $growth > 0 ? $growth : 0;
    }

    public function getUnfollowersAttribute()
    {
        $prev = $this->getPreviousReport();
        if (!$prev) return null;

        $growth = $this->audiences - $prev->audiences;
        return $growth < 0 ? abs($growth) : 0;
    }

    /**
     * Scope for filtering SocialMediaReport
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('source', 'like', "%{$search}%");
        });

        $query->when($filters['platform'] ?? null, function ($q, $platform) {
            if ($platformEnum = SocialMediaPlatform::tryFrom($platform)) {
                $q->where('social_media_platform_name', $platformEnum->value);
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
