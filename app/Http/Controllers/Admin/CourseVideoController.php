<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseVideo;
use App\Support\YouTube;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseVideoController extends Controller
{
    public function index(Course $course): View
    {
        return view('admin.courses.videos.index', [
            'course' => $course,
            'videos' => $course->videos()->get(),
        ]);
    }

    public function create(Course $course): View
    {
        return view('admin.courses.videos.form', [
            'course' => $course,
            'video' => new CourseVideo([
                'is_active' => true,
                'sort_order' => ($course->videos()->max('sort_order') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $video = $course->videos()->create($this->validated($request, $course));

        return redirect()->route('admin.courses.videos.index', $course)
            ->with('status', "ভিডিও যোগ করা হয়েছে: {$video->title}");
    }

    public function edit(Course $course, CourseVideo $video): View
    {
        return view('admin.courses.videos.form', compact('course', 'video'));
    }

    public function update(Request $request, Course $course, CourseVideo $video): RedirectResponse
    {
        $video->update($this->validated($request, $course, $video));

        return redirect()->route('admin.courses.videos.index', $course)
            ->with('status', "ভিডিও আপডেট করা হয়েছে: {$video->title}");
    }

    public function destroy(Course $course, CourseVideo $video): RedirectResponse
    {
        $title = $video->title;
        $video->delete();

        return redirect()->route('admin.courses.videos.index', $course)
            ->with('status', "ভিডিও ডিলিট করা হয়েছে: {$title}");
    }

    private function validated(Request $request, Course $course, ?CourseVideo $video = null): array
    {
        $data = $request->validate([
            'youtube_url' => ['required', 'string', 'max:500'],
            'title' => ['nullable', 'string', 'max:255'],
            'episode_bn' => ['nullable', 'string', 'max:255'],
            'episode_en' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'regex:/^\d{1,2}(:\d{2}){1,2}$/'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'youtube_url.required' => 'YouTube ভিডিওর লিংক দিন।',
            'duration.regex' => 'সময় এভাবে লিখুন: 2:14 বা 1:02:30',
        ]);

        $youtubeId = YouTube::videoId($data['youtube_url']);
        if (! $youtubeId) {
            throw ValidationException::withMessages(['youtube_url' => 'সঠিক YouTube ভিডিও লিংক দিন (যেমন https://youtu.be/xxxxxxxxxxx)।']);
        }

        $duplicate = $course->videos()->where('youtube_id', $youtubeId)
            ->when($video, fn ($q) => $q->whereKeyNot($video->id))->exists();
        if ($duplicate) {
            throw ValidationException::withMessages(['youtube_url' => 'এই ভিডিওটি এই কোর্সে আগেই যোগ করা আছে।']);
        }

        // Title left blank: take it from YouTube.
        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            $title = YouTube::title($youtubeId)
                ?? throw ValidationException::withMessages(['title' => 'YouTube থেকে টাইটেল আনা যায়নি, নিজে লিখে দিন।']);
        }

        return [
            'youtube_id' => $youtubeId,
            'title' => $title,
            'episode_bn' => $data['episode_bn'] ?? null,
            'episode_en' => $data['episode_en'] ?? null,
            'duration' => $data['duration'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
