<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * 80,000 demo students (users.is_demo = 1, no phone/email/password) and their enrollments:
 * courses that have videos (japanese, arabic) get 60k+, the rest 30k–45k.
 *
 * Re-running replaces the previous demo data. Real students are never touched.
 * Run: php artisan db:seed --class=DemoStudentSeeder
 * Remove: php artisan tinker --execute="App\Models\User::where('is_demo', true)->delete();"
 */
class DemoStudentSeeder extends Seeder
{
    private const TOTAL = 80000;

    private const CHUNK = 2000;

    /** Courses with videos on the landing page. */
    private const VIDEO_COURSES = ['japanese', 'arabic'];

    public function run(): void
    {
        mt_srand(20261220); // same numbers every run

        $role = Role::findOrCreate('students', 'web');
        $this->removeExisting();

        // 1) Users
        $this->command?->info('Creating '.number_format(self::TOTAL).' demo students...');
        $first = ['Rahim', 'Karim', 'Abdul', 'Mohammad', 'Rafiq', 'Sakib', 'Tanvir', 'Imran', 'Arif', 'Hasan', 'Mahmud', 'Rakib', 'Shakil', 'Fahim', 'Nayeem', 'Rayhan', 'Jahid', 'Sabbir', 'Mehedi', 'Riad',
            'Ayesha', 'Fatema', 'Nusrat', 'Sumaiya', 'Jannat', 'Taslima', 'Sadia', 'Mim', 'Tania', 'Riya', 'Farzana', 'Nadia', 'Sharmin', 'Lamia', 'Sanjida', 'Afroza', 'Rumana', 'Shirin', 'Mitu', 'Tasnim'];
        $last = ['Hossain', 'Ahmed', 'Islam', 'Rahman', 'Uddin', 'Khan', 'Chowdhury', 'Sarkar', 'Mia', 'Akter', 'Begum', 'Sultana', 'Talukder', 'Mollah', 'Sheikh', 'Bhuiyan', 'Haque', 'Alam', 'Karim', 'Siddique'];

        $now = time();
        $yearAgo = $now - 365 * 86400;
        $joined = []; // id => unix time

        for ($done = 0; $done < self::TOTAL; $done += self::CHUNK) {
            $rows = [];
            for ($i = 0; $i < min(self::CHUNK, self::TOTAL - $done); $i++) {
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
            $count = in_array($course->slug, self::VIDEO_COURSES, true)
                ? mt_rand(60000, 65000)
                : mt_rand(30000, 45000);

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

            $this->command?->info(sprintf('  %-12s %s students', $course->slug, number_format($count)));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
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
            DB::table('users')->whereIn('id', $ids)->delete();
        });
    }
}
