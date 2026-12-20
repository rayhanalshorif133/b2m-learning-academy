@extends('student.layouts.app')

@section('title', 'ড্যাশবোর্ড')

@include('student.partials.course-styles')

@push('styles')
<style>
  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
  .stat { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.25rem; text-decoration: none; color: inherit; }
  .stat .label { color: var(--muted); font-size: .95rem; }
  .stat .value { font: 700 2rem 'Inter', sans-serif; color: var(--green-700); margin-top: .25rem; font-variant-numeric: tabular-nums; }
  .stat .value.small { font-size: 1.15rem; padding-top: .55rem; }
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
  .section-head h3 { font-size: 1.2rem; }
  .section-head a { font-weight: 600; text-decoration: none; }
</style>
@endpush

@section('content')
  <h1>স্বাগতম, {{ auth()->user()->name }}!</h1>
  <p class="sub">আপনার স্টুডেন্ট পোর্টাল।</p>

  <div class="stats">
    <a class="stat" href="{{ route('student.courses.mine') }}">
      <div class="label">এনরোল করা কোর্স</div>
      <div class="value">{{ $myCourses->count() }}</div>
    </a>
    <a class="stat" href="{{ route('student.courses.index') }}">
      <div class="label">মোট কোর্স</div>
      <div class="value">{{ $totalCourses }}</div>
    </a>
    <div class="stat">
      <div class="label">যোগদান</div>
      <div class="value small">{{ auth()->user()->created_at->format('d M Y') }}</div>
    </div>
  </div>

  <div class="section-head">
    <h3>আমার কোর্স</h3>
    <a href="{{ route('student.courses.index') }}">সব কোর্স →</a>
  </div>

  @if ($myCourses->isEmpty())
    <div class="empty-box">
      এখনো কোনো কোর্সে এনরোল করেননি।<br />
      <a class="btn btn-primary" href="{{ route('student.courses.index') }}">কোর্স দেখুন ও এনরোল করুন</a>
    </div>
  @else
    <div class="courses">
      @foreach ($myCourses as $course)
        @include('student.partials.course-card', ['course' => $course, 'enrolled' => true, 'enrolledAt' => $course->pivot->created_at])
      @endforeach
    </div>
  @endif
@endsection
