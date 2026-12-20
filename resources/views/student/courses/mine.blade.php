@extends('student.layouts.app')

@section('title', 'আমার কোর্স')

@include('student.partials.course-styles')

@section('content')
  <h1>আমার কোর্স</h1>
  <p class="sub">আপনি যেসব কোর্সে এনরোল করেছেন।</p>

  @include('student.partials.flash')

  @if ($courses->isEmpty())
    <div class="empty-box">
      এখনো কোনো কোর্সে এনরোল করেননি।<br />
      <a class="btn btn-primary" href="{{ route('student.courses.index') }}">কোর্স দেখুন</a>
    </div>
  @else
    <div class="courses">
      @foreach ($courses as $course)
        @include('student.partials.course-card', ['course' => $course, 'enrolled' => true, 'enrolledAt' => $course->pivot->created_at])
      @endforeach
    </div>
  @endif
@endsection
