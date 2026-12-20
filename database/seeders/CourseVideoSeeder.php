<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseVideo;
use Illuminate\Database\Seeder;

/** The YouTube videos and playlists that were hardcoded in the landing page. Safe to re-run. */
class CourseVideoSeeder extends Seeder
{
    public function run(): void
    {
        $playlists = ['japanese' => 'PLbjN1BKVMGNs', 'arabic' => 'PLS1L0LhdnvgQ'];

        // [youtube id, duration, episode (bn), episode (en), title]
        $videos = [
            'japanese' => [
                ['IlABYROSwLk', '1:05', 'পর্ব ০ · ভূমিকা', 'Episode 0 · Introduction', 'জাপানি ভাষা শিখুন সহজ বাংলায় | একদম নতুনদের জন্য | Japanese for Beginners in Bangla'],
                ['0O_xA9Qz7vA', '2:14', 'লেসন ১ · সম্ভাষণ, কুশল ও পরিচয়', 'Lesson 1 · Greetings & Introduction', 'জাপানি ভাষা শিখুন বাংলায় | লেসন ১ – সম্ভাষণ, কুশল ও নিজের পরিচয় | Japanese for Beginners in Bangla'],
                ['n21wNPS69Yk', '2:27', 'লেসন ২ · আমি, তুমি, এটা, ওটা', 'Lesson 2 · Pronouns (I, You, This, That)', 'জাপানি ভাষা শিক্ষা লেসন ২ | আমি, তুমি, এটা, ওটা জাপানিতে | B2M Learning Academy'],
                ['6X-JNWAoJYo', '2:23', 'লেসন ০৩ · দৈনন্দিন ৮টি দরকারি বাক্য', 'Lesson 3 · 8 Useful Daily Sentences', 'জাপানি ভাষা শিখুন বাংলায় | লেসন ০৩ | দৈনন্দিন ৮টি দরকারি বাক্য'],
            ],
            'arabic' => [
                ['6Kn2j--MTc4', '1:00', 'পর্ব ০ · ভূমিকা', 'Episode 0 · Introduction', 'বাংলা জানলেই আরবি সহজ! 🔥 শূন্য থেকে আরবি ভাষা শিক্ষা | ভূমিকা পর্ব | B2M Learning Academy'],
                ['NIVqIPy3OkY', '2:19', 'লেসন ১ · সালাম ও পরিচয়', 'Lesson 1 · Greetings & Introduction', 'আরবিতে সালাম, কুশল ও নিজের পরিচয় | আরবি ভাষা শিক্ষা লেসন ১ | Arabic for Beginners in Bangla'],
                ['IN5MmdpODV0', '2:17', 'লেসন ২ · আনা, আনতা, আনতি, হাজা', 'Lesson 2 · Pronouns (Ana, Anta, Anti, Hadha)', 'আরবি শিখুন সহজে | আনা, আনতা, আনতি, হাজা | Arabic for Bangla Speakers – Lesson 2'],
                ['8Kya3Sq8Htg', '2:29', 'লেসন ৩ · ধন্যবাদ, দয়া করে, হ্যাঁ-না', 'Lesson 3 · Thank You, Please, Yes & No', 'আরবিতে ধন্যবাদ, দয়া করে, হ্যাঁ-না কিভাবে বলবেন? | Arabic Lesson 3 | B2M'],
                ['6GRDnc9Jxh0', '2:15', 'লেসন ৪ · ১ থেকে ১০ গণনা', 'Lesson 4 · Numbers 1 to 10', 'আরবিতে ১ থেকে ১০ গণনা শিখুন মাত্র ২ মিনিটে! | আরবি ভাষা শিক্ষা লেসন ০৪ | B2M Learning Academy'],
            ],
        ];

        foreach ($videos as $slug => $list) {
            $course = Course::where('slug', $slug)->first();
            if (! $course) {
                continue;
            }

            $course->update(['youtube_playlist_id' => $playlists[$slug] ?? null]);

            foreach ($list as $i => [$id, $duration, $episodeBn, $episodeEn, $title]) {
                CourseVideo::updateOrCreate(
                    ['course_id' => $course->id, 'youtube_id' => $id],
                    [
                        'title' => $title,
                        'duration' => $duration ?: null,
                        'episode_bn' => $episodeBn,
                        'episode_en' => $episodeEn,
                        'sort_order' => $i + 1,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
