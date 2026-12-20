<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

/** The 8 courses shown on the landing page (same titles and descriptions). */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['japanese', 'language', 'জাপানি কোর্স (Japanese)', 'হিরাগানা ও কাতাকানা থেকে শুরু করে স্পোকেন জাপানি এবং জাপানে পড়াশোনা বা চাকরির জন্য JLPT N5/N4 প্রস্তুতি।'],
            ['korean', 'language', 'কোরিয়ান কোর্স (Korean)', 'হাঙ্গুল বর্ণমালা, দৈনন্দিন কথোপকথন এবং কোরিয়া যাওয়ার EPS-TOPIK / TOPIK পরীক্ষার সম্পূর্ণ প্রস্তুতি।'],
            ['arabic', 'language', 'আরবি কোর্স (Arabic)', 'মধ্যপ্রাচ্যে চাকরি ও দৈনন্দিন যোগাযোগের জন্য প্র্যাকটিক্যাল স্পোকেন আরবি ও প্রয়োজনীয় শব্দভাণ্ডার।'],
            ['english', 'language', 'স্পোকেন ইংলিশ ও গ্রামার', 'সহজ বাংলায় ইংরেজি বলা, গ্রামার, সঠিক উচ্চারণ এবং বিদেশ/ইন্টারভিউ কমিউনিকেশন প্রস্তুতি।'],
            ['computer', 'skill', 'কম্পিউটার ও অফিস স্কিল', 'MS Word, Excel, PowerPoint, Google Workspace এবং অফিস ও পড়াশোনার জন্য প্রয়োজনীয় বেসিক আইটি স্কিল।'],
            ['digital', 'skill', 'ডিজিটাল ও ফ্রিল্যান্সিং স্কিল', 'Canva ডিজাইন, বেসিক ভিডিও এডিটিং, AI টুলস ব্যবহার এবং অনলাইন কাজের জন্য আধুনিক ডিজিটাল দক্ষতা।'],
            ['career', 'skill', 'ক্যারিয়ার, CV ও ইন্টারভিউ', 'প্রফেশনাল CV তৈরি, চাকরি ও ভিসা ইন্টারভিউয়ের প্রস্তুতি, ইমেইল রাইটিং ও প্রেজেন্টেশন স্কিল।'],
            ['study', 'skill', 'স্টাডি হ্যাকস ও পরীক্ষার প্রস্তুতি', 'কার্যকর স্টাডি রুটিন, দ্রুত পড়া মনে রাখার কৌশল, নোট নেওয়া এবং সময় ব্যবস্থাপনা গাইড।'],
        ];

        foreach ($courses as $i => [$slug, $category, $title, $description]) {
            Course::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'is_free' => true,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
