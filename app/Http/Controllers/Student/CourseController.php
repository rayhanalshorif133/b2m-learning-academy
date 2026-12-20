<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CourseController extends Controller
{
    /** All active courses, with an Enroll button on the ones the student hasn't joined. */
    public function index(Request $request): View
    {
        return view('student.courses.index', [
            'courses' => Course::active()->withCount('activeVideos')->get(),
            'enrolledIds' => $request->user()->courses()->pluck('courses.id')->all(),
        ]);
    }

    /** Courses the student is enrolled in. */
    public function mine(Request $request): View
    {
        return view('student.courses.mine', [
            'courses' => $request->user()->courses()->withCount('activeVideos')->orderByPivot('created_at', 'desc')->get(),
        ]);
    }

    /** Video player for an enrolled course. ?v=<youtube id> picks the video. */
    public function learn(Request $request, Course $course): View|RedirectResponse
    {
        if (! $request->user()->courses()->whereKey($course->id)->exists()) {
            return redirect()->route('student.courses.index')->with([
                'status' => "ভিডিও দেখতে আগে \"{$course->title}\" কোর্সে এনরোল করুন।",
                'status_type' => 'info',
            ]);
        }

        $videos = $course->activeVideos()->get();
        $current = $videos->firstWhere('youtube_id', $request->query('v')) ?? $videos->first();

        // Data for the player's JS (switching videos without reloading).
        $playlist = $videos->map(fn ($v) => [
            'id' => $v->youtube_id,
            'title' => $v->title,
            'ep' => $v->episode_bn ?? '',
            'url' => $v->watchUrl(),
        ])->values();
        $currentIndex = $current ? $videos->search(fn ($v) => $v->is($current)) : 0;

        return view('student.courses.learn', compact('course', 'videos', 'current', 'playlist', 'currentIndex'));
    }

    public function enroll(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->is_active, 404);

        $result = $request->user()->courses()->syncWithoutDetaching([$course->id]);

        if (empty($result['attached'])) {
            return back()->with(['status' => "আপনি আগেই \"{$course->title}\" কোর্সে এনরোল করেছেন।", 'status_type' => 'info']);
        }

        Cache::forget(Course::ENROLL_COUNTS_CACHE);
        \App\Services\LandingStats::forget();

        return redirect()->route('student.courses.mine')
            ->with('status', "\"{$course->title}\" কোর্সে এনরোল সফল হয়েছে!");
    }
}
