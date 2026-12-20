<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Demo students (users.is_demo = 1, no phone/email/password) and their enrollments.
 * Enough demo students are added for STUDENTS registered students in total (real + demo).
 * Each course ends up with exactly ENROLLMENTS[slug] enrollments in total (real + demo):
 * the seeder only adds the demo enrollments needed on top of the real ones.
 * These counts are what the landing page and both panels show (read from the database).
 *
 * Re-running replaces the previous demo data. Real students are never touched.
 * Run: php artisan db:seed --class=DemoStudentSeeder
 * Remove: php artisan tinker --execute="App\Models\User::where('is_demo', true)->delete();"
 */
class DemoStudentSeeder extends Seeder
{
    /** Registered students in total (real + demo). */
    private const STUDENTS = 81511;

    private const CHUNK = 2000;

    /** Total enrollments per course slug (real + demo). Must not exceed STUDENTS. */
    private const ENROLLMENTS = [
        'japanese' => 54678,
        'korean' => 32060,
        'arabic' => 62390,
        'english' => 35371,
        'computer' => 44118,
        'digital' => 33960,
        'career' => 34136,
        'study' => 31223,
    ];

    /** For a course added later in the admin panel that has no entry above. */
    private const DEFAULT_ENROLLMENTS = 30000;

    public function run(): void
    {
        mt_srand(20261220); // same numbers every run

        $role = Role::findOrCreate('students', 'web');
        $this->removeExisting();
        $total = max(0, self::STUDENTS - \App\Models\User::role('students')->count());

        // 1) Users
        $this->command?->info('Creating '.number_format($total).' demo students...');
        $first = ['Rahim', 'Karim', 'Abdul', 'Mohammad', 'Rafiq', 'Sakib', 'Tanvir', 'Imran', 'Arif', 'Hasan', 'Mahmud', 'Rakib', 'Shakil', 'Fahim', 'Nayeem', 'Rayhan', 'Jahid', 'Sabbir', 'Mehedi', 'Riad',
            'Ayesha', 'Fatema', 'Nusrat', 'Sumaiya', 'Jannat', 'Taslima', 'Sadia', 'Mim', 'Tania', 'Riya', 'Farzana', 'Nadia', 'Sharmin', 'Lamia', 'Sanjida', 'Afroza', 'Rumana', 'Shirin', 'Mitu', 'Tasnim'];
        $last = ['Hossain', 'Ahmed', 'Islam', 'Rahman', 'Uddin', 'Khan', 'Chowdhury', 'Sarkar', 'Mia', 'Akter', 'Begum', 'Sultana', 'Talukder', 'Mollah', 'Sheikh', 'Bhuiyan', 'Haque', 'Alam', 'Karim', 'Siddique'];

        $now = time();
        $yearAgo = $now - 365 * 86400;
        $joined = []; // id => unix time

        for ($done = 0; $done < $total; $done += self::CHUNK) {
            $rows = [];
            for ($i = 0; $i < min(self::CHUNK, $total - $done); $i++) {
                $ts = date('Y-m-d H:i:s', mt_rand($yearAgo, $now));
                $rows[] = [
                    'name' => $first[mt_rand(0, count($first) - 1)].' '.$last[mt_rand(0, count($last) - 1)],
                    'is_demo' => true,
                    'is_admin' => false,
                    'created_at' => $ts,
                    'updated_at' => $ts,
                ];
            }
            DB::table('users')->insert($rows);
        }

        DB::table('users')->where('is_demo', true)->orderBy('id')->select('id', 'created_at')
            ->chunk(10000, function ($users) use (&$joined) {
                foreach ($users as $u) {
                    $joined[$u->id] = strtotime($u->created_at);
                }
            });
        $ids = array_keys($joined);

        // 2) students role
        foreach (array_chunk($ids, 5000) as $chunk) {
            DB::table('model_has_roles')->insert(array_map(fn ($id) => [
                'role_id' => $role->id, 'model_type' => \App\Models\User::class, 'model_id' => $id,
            ], $chunk));
        }

        // 3) Enrollments
        foreach (Course::orderBy('sort_order')->get() as $course) {
            $target = self::ENROLLMENTS[$course->slug] ?? self::DEFAULT_ENROLLMENTS;
            $real = DB::table('enrollments')->where('course_id', $course->id)->count(); // demo ones were removed above
            $count = max(0, min($target - $real, count($ids)));

            $picked = $ids;
            shuffle($picked);
            $picked = array_slice($picked, 0, $count);

            foreach (array_chunk($picked, 5000) as $chunk) {
                DB::table('enrollments')->insert(array_map(function ($id) use ($course, $joined, $now) {
                    // Enrolled within 30 days of joining, never in the future.
                    $ts = date('Y-m-d H:i:s', $joined[$id] + mt_rand(0, min(30 * 86400, $now - $joined[$id])));

                    return ['user_id' => $id, 'course_id' => $course->id, 'created_at' => $ts, 'updated_at' => $ts];
                }, $chunk));
            }

            $this->command?->info(sprintf('  %-12s %s students (%s demo + %s real)', $course->slug, number_format($count + $real), number_format($count), number_format($real)));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        \Illuminate\Support\Facades\Cache::forget(Course::ENROLL_COUNTS_CACHE);

        // Completions and job placements belong to these demo students.
        $this->call(DemoCareerSeeder::class);
    }

    private function removeExisting(): void
    {
        $existing = DB::table('users')->where('is_demo', true)->count();
        if ($existing === 0) {
            return;
        }

        $this->command?->info('Removing '.number_format($existing).' previous demo students...');
        DB::table('users')->where('is_demo', true)->select('id')->orderBy('id')->chunkById(5000, function ($users) {
            $ids = $users->pluck('id')->all();
            DB::table('model_has_roles')->where('model_type', \App\Models\User::class)->whereIn('model_id', $ids)->delete();
            DB::table('enrollments')->whereIn('user_id', $ids)->delete();
            DB::table('course_completions')->whereIn('user_id', $ids)->delete();
            DB::table('job_placements')->whereIn('user_id', $ids)->delete();
            DB::table('users')->whereIn('id', $ids)->delete();
        });
    }
}
