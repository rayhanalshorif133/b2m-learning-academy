<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CourseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->ajax()) {
            return view('admin.courses.index');
        }

        return DataTables::eloquent(Course::query()->withCount(['students', 'videos']))
            ->addIndexColumn()
            ->editColumn('category', fn (Course $c) => $c->categoryLabel())
            ->editColumn('is_free', fn (Course $c) => $c->is_free
                ? '<span class="badge badge-ok">ফ্রি</span>'
                : '<span class="badge badge-no">পেইড</span>')
            ->editColumn('is_active', fn (Course $c) => $c->is_active
                ? '<span class="badge badge-ok">চালু</span>'
                : '<span class="badge badge-no">বন্ধ</span>')
            ->addColumn('action', fn (Course $c) => '<span class="row-actions">'
                .'<a class="btn-sm" href="'.route('admin.courses.videos.index', $c).'">ভিডিও</a>'
                .'<a class="btn-sm" href="'.route('admin.courses.edit', $c).'">এডিট</a></span>')
            ->rawColumns(['is_free', 'is_active', 'action'])
            ->only(['DT_RowIndex', 'title', 'slug', 'category', 'is_free', 'is_active', 'students_count', 'videos_count', 'sort_order', 'action'])
            ->toJson();
    }

    public function create(): View
    {
        return view('admin.courses.form', [
            'course' => new Course(['category' => 'skill', 'is_free' => true, 'is_active' => true, 'sort_order' => (Course::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::create($this->validated($request));

        return redirect()->route('admin.courses.index')->with('status', "\"{$course->title}\" কোর্স যোগ করা হয়েছে।");
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', ['course' => $course->loadCount('students')]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request, $course));
        Course::forgetLandingCache();

        return redirect()->route('admin.courses.index')->with('status', "\"{$course->title}\" কোর্স আপডেট করা হয়েছে।");
    }

    private function validated(Request $request, ?Course $course = null): array
    {
        // Slug: typed value, else built from the title; Bengali-only titles give an empty slug, so fall back.
        $slug = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        $request->merge(['slug' => $slug !== '' ? $slug : 'course-'.Str::lower(Str::random(6))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'youtube_playlist' => ['nullable', 'string', 'max:500'],
            'category' => ['required', Rule::in(['language', 'skill'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'কোর্সের নাম লিখুন।',
            'slug.unique' => 'এই স্লাগ আগেই ব্যবহার হয়েছে, অন্য একটি দিন।',
            'slug.alpha_dash' => 'স্লাগে শুধু ইংরেজি অক্ষর, সংখ্যা ও - ব্যবহার করুন।',
        ]);

        $playlist = $data['youtube_playlist'] ?? null;
        unset($data['youtube_playlist']);
        $data['youtube_playlist_id'] = \App\Support\YouTube::playlistId($playlist);
        if (filled($playlist) && ! $data['youtube_playlist_id']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['youtube_playlist' => 'সঠিক YouTube প্লেলিস্ট লিংক দিন (…?list=PL…)।']);
        }

        $data['is_free'] = $request->boolean('is_free');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
