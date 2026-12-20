{{-- One course card. $course, $enrolled (bool), optional $enrolledAt. --}}
<div class="course">
  <div class="course-top {{ $course->category }}">
    <div class="tags">
      <span class="tag">{{ $course->categoryLabel() }}</span>
      @if ($course->is_free)<span class="tag tag-free">ফ্রি</span>@endif
    </div>
    <h3>{{ $course->title }}</h3>
  </div>
  <div class="course-body">
    <p>{{ $course->description }}</p>
    @if ($enrolled)
      <div class="enrolled">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        এনরোল করা হয়েছে
      </div>
      @isset($enrolledAt)<div class="meta">এনরোল: {{ $enrolledAt->format('d M Y') }}</div>@endisset
      @if (($course->active_videos_count ?? 0) > 0)
        <a class="btn btn-primary watch" href="{{ route('student.courses.learn', $course) }}">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
          ভিডিও দেখুন ({{ $course->active_videos_count }}টি)
        </a>
      @else
        <div class="meta soon">⏳ ভিডিও শীঘ্রই আসছে</div>
      @endif
    @else
      <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
        @csrf
        <button type="submit" class="btn btn-primary">এনরোল করুন</button>
      </form>
    @endif
  </div>
</div>
