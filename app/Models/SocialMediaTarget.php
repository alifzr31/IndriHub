<?php

namespace App\Models;

use App\Enums\SocialMediaPlatform;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class SocialMediaTarget extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'target_month',
        'social_media_platform_name',
        'target_audiences',
        'target_visitors',
        'target_uploads',
        'target_likes',
    ];

    protected $casts = [
        'target_month' => 'date',
        'social_media_platform_name' => SocialMediaPlatform::class,
        'target_audiences' => 'integer',
        'target_visitors' => 'integer',
        'target_uploads' => 'integer',
        'target_likes' => 'integer',
    ];
}
