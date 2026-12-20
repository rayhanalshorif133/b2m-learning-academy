<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Course extends Model
{
    protected $fillable = ['slug', 'title', 'description', 'youtube_playlist_id', 'category', 'is_free', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_free' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    public function videos(): HasMany
    {
        return $this->hasMany(CourseVideo::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Videos students can watch (চালু), in display order. */
    public function activeVideos(): HasMany
    {
        return $this->videos()->where('is_active', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public const ENROLL_COUNTS_CACHE = 'course-enroll-counts';

    /** Enrolled-student count per course slug (landing page). Cached; cleared on every enroll. */
    public static function enrollCounts(): array
    {
        return Cache::remember(self::ENROLL_COUNTS_CACHE, now()->addHour(), function () {
            $counts = DB::table('enrollments')->select('course_id', DB::raw('COUNT(*) as total'))
                ->groupBy('course_id')->pluck('total', 'course_id');

            return static::pluck('id', 'slug')->map(fn ($id) => (int) ($counts[$id] ?? 0))->all();
        });
    }

    public const LANDING_VIDEOS_CACHE = 'course-landing-videos';

    /**
     * Active videos per course slug, in the shape the landing page's courseCatalog uses:
     * { slug: { playlistId, videos: [{ id, title, duration, episode: { bn, en } }] } }
     */
    public static function landingVideos(): array
    {
        return Cache::remember(self::LANDING_VIDEOS_CACHE, now()->addHour(), function () {
            return static::with(['videos' => fn ($q) => $q->where('is_active', true)])->get()
                ->mapWithKeys(fn (Course $course) => [$course->slug => [
                    'playlistId' => $course->youtube_playlist_id,
                    'videos' => $course->videos->values()->map(fn (CourseVideo $v, $i) => [
                        'id' => $v->youtube_id,
                        'title' => $v->title,
                        'duration' => $v->duration,
                        'episode' => [
                            'bn' => $v->episode_bn ?: ($i === 0 ? 'পর্ব '.self::bnDigits($i + 1) : 'লেসন '.self::bnDigits($i + 1)),
                            'en' => $v->episode_en ?: ($v->episode_bn ?: 'Lesson '.($i + 1)),
                        ],
                    ])->all(),
                ]])->all();
        });
    }

    public static function forgetLandingCache(): void
    {
        Cache::forget(self::LANDING_VIDEOS_CACHE);
        \App\Services\LandingStats::forget();
    }

    private static function bnDigits(int $n): string
    {
        return strtr((string) $n, ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']);
    }

    public function categoryLabel(): string
    {
        return $this->category === 'language' ? 'ভাষা' : 'স্কিল';
    }
}
