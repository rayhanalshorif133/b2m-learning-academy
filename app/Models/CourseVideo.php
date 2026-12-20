<?php

namespace App\Models;

use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseVideo extends Model
{
    protected $fillable = ['course_id', 'youtube_id', 'title', 'episode_bn', 'episode_en', 'duration', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        // The landing page caches course videos; refresh it after any change.
        static::saved(fn () => Course::forgetLandingCache());
        static::deleted(fn () => Course::forgetLandingCache());
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function watchUrl(): string
    {
        return YouTube::watchUrl($this->youtube_id);
    }

    public function thumbnail(): string
    {
        return YouTube::thumbnail($this->youtube_id);
    }
}
