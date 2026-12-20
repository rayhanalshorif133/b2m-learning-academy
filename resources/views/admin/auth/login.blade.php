@extends('admin.layouts.base')

@section('title', 'অ্যাডমিন লগইন')

@push('styles')
<style>
  .auth {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1.1fr 1fr;
  }
  .auth-brand {
    background: radial-gradient(circle at 20% 20%, rgba(47,168,79,.25), transparent 55%),
                linear-gradient(160deg, var(--green-800), var(--green-900));
    color: #fff;
    padding: 3rem;
    display: flex; flex-direction: column; justify-content: space-between;
  }
  .auth-brand .logo { display: flex; align-items: center; gap: .75rem; color: #fff; text-decoration: none; }
  .auth-brand .logo img { width: 48px; height: 48px; border-radius: 12px; background: #fff; object-fit: contain; }
  .auth-brand .logo span { font: 700 1.15rem 'Anek Bangla', 'Inter', sans-serif; }
  .auth-brand h1 { font-size: clamp(1.8rem, 3vw, 2.6rem); max-width: 18ch; margin-bottom: 1rem; }
  .auth-brand p { color: rgba(255,255,255,.78); max-width: 42ch; font-size: 1.05rem; }
  .auth-brand small { color: rgba(255,255,255,.55); }

  .auth-form { display: flex; align-items: center; justify-content: center; padding: 2rem 1.25rem; }
  .card { width: 100%; max-width: 400px; }
  .card h2 { font-size: 1.75rem; margin-bottom: .35rem; }
  .card .sub { color: var(--muted); margin-bottom: 2rem; }

  .field { margin-bottom: 1.1rem; }
  .field label { display: block; font-weight: 600; margin-bottom: .4rem; font-size: .95rem; }
  .field input {
    width: 100%; padding: .8rem .95rem;
    border: 1px solid var(--line); border-radius: 10px; background: #fff;
    font: 400 1rem 'Inter', 'Hind Siliguri', sans-serif; color: var(--ink);
  }
  .field input:focus { outline: none; border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(47,168,79,.18); }
  .field input[aria-invalid="true"] { border-color: var(--danger); }
  .error { color: var(--danger); font-size: .9rem; margin-top: .35rem; }
  .row { display: flex; align-items: center; justify-content: space-between; margin: .25rem 0 1.5rem; }
  .check { display: flex; align-items: center; gap: .5rem; color: var(--muted); font-size: .95rem; cursor: pointer; }
  .check input { width: 16px; height: 16px; accent-color: var(--green-700); }
  .btn-block { width: 100%; }
  .back { display: block; text-align: center; margin-top: 1.5rem; color: var(--muted); font-size: .95rem; text-decoration: none; }
  .back:hover { color: var(--green-700); }

  @media (max-width: 860px) {
    .auth { grid-template-columns: 1fr; }
    .auth-brand { padding: 1.5rem; gap: 1.5rem; }
    .auth-brand h1 { font-size: 1.6rem; }
    .auth-brand .pitch p, .auth-brand small { display: none; }
  }
</style>
@endpush

@section('body')
<main class="auth">
  <section class="auth-brand">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ asset('branding/logo.png') }}" alt="" />
      <span>B2M Learning Academy</span>
    </a>
    <div class="pitch">
      <h1>অ্যাডমিন প্যানেলে স্বাগতম</h1>
      <p>কোর্স, ভিডিও আর শিক্ষার্থীদের তথ্য এক জায়গা থেকে পরিচালনা করুন।</p>
    </div>
    <small>&copy; {{ date('Y') }} B2M Learning Academy</small>
  </section>

  <section class="auth-form">
    <div class="card">
      <h2>লগইন করুন</h2>
      <p class="sub">অ্যাডমিন অ্যাকাউন্ট দিয়ে প্রবেশ করুন।</p>

      <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="field">
          <label for="email">ইমেইল</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}"
                 autocomplete="username" required autofocus
                 @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
          @error('email')
            <p class="error" id="email-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="field">
          <label for="password">পাসওয়ার্ড</label>
          <input id="password" name="password" type="password"
                 autocomplete="current-password" required
                 @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />
          @error('password')
            <p class="error" id="password-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="row">
          <label class="check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) />
            আমাকে মনে রাখুন
          </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">লগইন</button>
      </form>

      <a class="back" href="{{ route('home') }}">&larr; ওয়েবসাইটে ফিরে যান</a>
    </div>
  </section>
</main>
@endsection
