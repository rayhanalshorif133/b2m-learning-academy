@extends('admin.layouts.app')

@section('title', 'ড্যাশবোর্ড')

@push('styles')
<style>
  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
  .stat { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.25rem; text-decoration: none; color: inherit; }
  .stat .label { color: var(--muted); font-size: .95rem; }
  .stat .value { font: 700 2rem 'Inter', sans-serif; color: var(--green-700); margin-top: .25rem; font-variant-numeric: tabular-nums; }
</style>
@endpush

@section('content')
  <h1>ড্যাশবোর্ড</h1>
  <p class="sub">স্বাগতম, {{ auth()->user()->name }}।</p>

  <div class="stats">
    <a class="stat" href="{{ route('admin.users.index') }}">
      <div class="label">মোট ইউজার</div>
      <div class="value">{{ $userCount }}</div>
    </a>
    <div class="stat">
      <div class="label">অ্যাডমিন</div>
      <div class="value">{{ $adminCount }}</div>
    </div>
    <a class="stat" href="{{ route('admin.students.index') }}">
      <div class="label">স্টুডেন্টস</div>
      <div class="value">{{ $studentCount }}</div>
    </a>
    <a class="stat" href="{{ route('admin.enrollments.index') }}">
      <div class="label">এনরোলমেন্ট</div>
      <div class="value">{{ $enrollmentCount }}</div>
    </a>
  </div>
@endsection
