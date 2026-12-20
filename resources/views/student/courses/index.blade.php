@extends('student.layouts.app')

@section('title', 'কোর্স সমূহ')

@include('student.partials.course-styles')

@section('content')
  <h1>কোর্স সমূহ</h1>
  <p class="sub">পছন্দের কোর্সে এনরোল করুন। সব কোর্স বর্তমানে ফ্রি।</p>

  @include('student.partials.flash')

  <div class="courses">
    @foreach ($courses as $course)
      @include('student.partials.course-card', ['course' => $course, 'enrolled' => in_array($course->id, $enrolledIds)])
    @endforeach
  </div>
@endsection
