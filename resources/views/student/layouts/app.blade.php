@extends('layouts.panel')

@section('brand-url', route('student.dashboard'))
@section('brand-name', 'স্টুডেন্ট পোর্টাল')
@section('logout-url', route('student.logout'))
@section('user-meta', auth()->user()->phone)

@section('menu')
      <li>
        <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
          ড্যাশবোর্ড
        </a>
      </li>
      <li>
        <a href="{{ route('student.courses.index') }}" class="{{ request()->routeIs('student.courses.index') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          কোর্স সমূহ
        </a>
      </li>
      <li>
        <a href="{{ route('student.courses.mine') }}" class="{{ request()->routeIs('student.courses.mine', 'student.courses.learn') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
          আমার কোর্স
        </a>
      </li>
      <li>
        <a href="{{ route('home') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
          হোম পেজ
        </a>
      </li>
@endsection
