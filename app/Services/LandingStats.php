<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Every figure the landing page's info sections show, read from the database
 * (cached for an hour; cleared on enroll, video changes and by the demo seeders).
 */
class LandingStats
{
    public const CACHE_KEY = 'landing-stats';

    public static function get(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHour(), function () {
            $students = User::role('students')->count();
            $enrollments = DB::table('enrollments')->count();
            $counts = Course::enrollCounts();

            $courses = Course::active()->withCount('activeVideos')->get()
                ->map(fn (Course $c) => [
                    'slug' => $c->slug,
                    'title' => $c->title,
                    'category' => $c->category,
                    'enrollments' => $counts[$c->slug] ?? 0,
                    'videos' => $c->active_videos_count,
                ])->values()->all();

            // Students with both a completion and a job placement; "learned first" when the
            // placement is on or after their first completion.
            $firstDone = DB::table('course_completions')
                ->select('user_id', DB::raw('MIN(completed_at) as first_done'))->groupBy('user_id');
            $career = DB::table('job_placements as p')
                ->joinSub($firstDone, 'c', 'c.user_id', '=', 'p.user_id')
                ->selectRaw('COUNT(*) as total, COALESCE(SUM(p.placed_at >= c.first_done), 0) as learn_first')
                ->first();

            return [
                'students' => $students,
                'enrollments' => $enrollments,
                'completions' => DB::table('course_completions')->count(),
                'coursesPerStudent' => $students ? round($enrollments / $students, 1) : 0,
                'courses' => $courses,
                'career' => [
                    'total' => (int) $career->total,
                    'learnFirst' => (int) $career->learn_first,
                    'workFirst' => (int) $career->total - (int) $career->learn_first,
                ],
            ];
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
