<?php

namespace Database\Seeders;

use App\Services\LandingStats;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo course completions and job placements for the demo students (users.is_demo = 1),
 * shown on the landing page ("Academy at a Glance" and "Career Impact").
 *
 * - COMPLETIONS course completions, picked from demo enrollments, 7–90 days after enrolling.
 * - LEARN_FIRST students get a job placement after their first completion,
 *   WORK_FIRST students one before it ("already working").
 *
 * Re-running replaces the previous demo rows. Real students are never touched.
 * Runs at the end of DemoStudentSeeder; alone: php artisan db:seed --class=DemoCareerSeeder
 */
class DemoCareerSeeder extends Seeder
{
    private const COMPLETIONS = 21693;

    private const LEARN_FIRST = 1486;

    private const WORK_FIRST = 1127;

    public function run(): void
    {
        mt_srand(20261221); // same numbers every run

        $demoIds = DB::table('users')->where('is_demo', true)->select('id');
        DB::table('job_placements')->whereIn('user_id', $demoIds)->delete();
        DB::table('course_completions')->whereIn('user_id', $demoIds)->delete();

        $now = time();
        $day = 86400;

        // 1) Completions: random demo enrollments at least 8 days old (room for a 7-day+ course).
        $enrollments = DB::table('enrollments')
            ->join('users', 'users.id', '=', 'enrollments.user_id')
            ->where('users.is_demo', true)
            ->where('enrollments.created_at', '<=', date('Y-m-d H:i:s', $now - 8 * $day))
            ->orderByRaw('RAND(20261221)')
            ->limit(self::COMPLETIONS)
            ->get(['enrollments.user_id', 'enrollments.course_id', 'enrollments.created_at']);

        $firstDone = []; // user_id => unix time of their first completion
        $rows = [];
        foreach ($enrollments as $e) {
            $done = min(strtotime($e->created_at) + mt_rand(7 * $day, 90 * $day), $now - $day);
            $firstDone[$e->user_id] = min($firstDone[$e->user_id] ?? PHP_INT_MAX, $done);
            $ts = date('Y-m-d H:i:s', $done);
            $rows[] = ['user_id' => $e->user_id, 'course_id' => $e->course_id, 'completed_at' => $ts, 'created_at' => $ts, 'updated_at' => $ts];
        }
        foreach (array_chunk($rows, 5000) as $chunk) {
            DB::table('course_completions')->insert($chunk);
        }

        // 2) Job placements for some of the students who completed a course.
        $users = array_keys($firstDone);
        sort($users);
        shuffle($users);

        $placements = [];
        foreach (array_slice($users, 0, self::LEARN_FIRST) as $id) {
            $first = $firstDone[$id];
            $placed = $first + mt_rand($day, max($day, min(180 * $day, $now - $first)));
            $placements[] = $this->placement($id, min($placed, $now));
        }
        foreach (array_slice($users, self::LEARN_FIRST, self::WORK_FIRST) as $id) {
            $placements[] = $this->placement($id, $firstDone[$id] - mt_rand($day, 365 * $day));
        }
        foreach (array_chunk($placements, 5000) as $chunk) {
            DB::table('job_placements')->insert($chunk);
        }

        LandingStats::forget();

        $this->command?->info(sprintf(
            '  %s course completions, %s job placements (%s learned first, %s worked first)',
            number_format(count($rows)), number_format(count($placements)),
            number_format(self::LEARN_FIRST), number_format(self::WORK_FIRST),
        ));
    }

    private function placement(int $userId, int $time): array
    {
        $ts = date('Y-m-d H:i:s', $time);

        return ['user_id' => $userId, 'placed_at' => $ts, 'created_at' => $ts, 'updated_at' => $ts];
    }
}
