{{-- Shared sidebar panel layout (admin panel + student portal). Child layouts fill:
     brand-url, brand-name, menu, logout-url and optionally user-meta. --}}
@extends('admin.layouts.base')

@push('styles')
<style>
  .shell { display: flex; min-height: 100vh; }

  /* Sidebar */
  .sidebar {
    width: 250px; flex-shrink: 0;
    background: var(--green-900); color: #fff;
    display: flex; flex-direction: column;
    position: sticky; top: 0; height: 100vh;
  }
  .sidebar .logo {
    display: flex; align-items: center; gap: .65rem;
    padding: 1.1rem 1.25rem; color: #fff; text-decoration: none;
    font: 700 1.1rem 'Anek Bangla', 'Inter', sans-serif;
    border-bottom: 1px solid rgba(255,255,255,.08);
  }
  .sidebar .logo img { width: 36px; height: 36px; border-radius: 9px; background: #fff; object-fit: contain; }
  .menu { list-style: none; padding: 1rem .75rem; display: flex; flex-direction: column; gap: .25rem; flex: 1; }
  .menu-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: rgba(255,255,255,.45); padding: .5rem .75rem .25rem; }
  .menu a {
    display: flex; align-items: center; gap: .75rem;
    padding: .7rem .85rem; border-radius: 10px;
    color: rgba(255,255,255,.8); text-decoration: none; font-weight: 500;
    transition: background .15s ease, color .15s ease;
  }
  .menu a svg { width: 20px; height: 20px; flex-shrink: 0; }
  .menu a:hover { background: rgba(255,255,255,.08); color: #fff; }
  .menu a.active { background: var(--green-500); color: #fff; }
  .sidebar-foot { padding: 1rem .75rem; border-top: 1px solid rgba(255,255,255,.08); }
  .sidebar-foot button {
    width: 100%; display: flex; align-items: center; gap: .75rem;
    padding: .7rem .85rem; border-radius: 10px; border: 0; cursor: pointer;
    background: transparent; color: rgba(255,255,255,.8);
    font: 500 1rem 'Hind Siliguri', 'Inter', sans-serif;
  }
  .sidebar-foot button:hover { background: rgba(255,255,255,.08); color: #fff; }
  .sidebar-foot svg { width: 20px; height: 20px; }

  /* Main */
  .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
  .topbar {
    background: #fff; border-bottom: 1px solid var(--line);
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    padding: .85rem 1.5rem; position: sticky; top: 0; z-index: 5;
  }
  .topbar h2 { font-size: 1.15rem; }
  .topbar .user { display: flex; align-items: center; gap: .6rem; color: var(--muted); font-size: .95rem; }

  /* Profile dropdown (top right) */
  .profile { position: relative; }
  .profile-btn {
    display: flex; align-items: center; gap: .6rem; text-align: right;
    background: none; border: 0; cursor: pointer; padding: .25rem .35rem; border-radius: 10px;
    color: var(--muted); font: inherit;
  }
  .profile-btn:hover { background: #f3f4f6; }
  .profile-btn .caret { width: 16px; height: 16px; transition: transform .15s ease; }
  .profile.open .profile-btn .caret { transform: rotate(180deg); }
  .profile-menu {
    display: none; position: absolute; right: 0; top: calc(100% + .4rem);
    min-width: 210px; background: #fff; border: 1px solid var(--line); border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,.12); padding: .4rem; z-index: 30;
  }
  .profile.open .profile-menu { display: block; }
  .profile-menu .who { padding: .55rem .7rem .65rem; border-bottom: 1px solid var(--line); margin-bottom: .35rem; }
  .profile-menu .who strong { display: block; color: var(--ink); font-size: .95rem; }
  .profile-menu .who small { color: var(--muted); font-size: .8rem; }
  .profile-menu button {
    width: 100%; display: flex; align-items: center; gap: .6rem;
    padding: .6rem .7rem; border: 0; border-radius: 8px; cursor: pointer;
    background: transparent; color: #dc2626; font: 500 .95rem 'Hind Siliguri', 'Inter', sans-serif;
  }
  .profile-menu button:hover { background: #fef2f2; }
  .profile-menu button svg { width: 18px; height: 18px; }
  .avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--green-700); color: #fff;
    display: grid; place-items: center; font: 600 .9rem 'Inter', sans-serif;
  }
  .menu-toggle { display: none; background: none; border: 0; cursor: pointer; color: var(--ink); }
  .menu-toggle svg { width: 26px; height: 26px; }
  .content { padding: 2rem 1.5rem; max-width: 1200px; width: 100%; margin: 0 auto; }
  .content h1 { font-size: 1.8rem; margin-bottom: .35rem; }
  .content .sub { color: var(--muted); margin-bottom: 2rem; }

  /* Every table in both panels (admin + student): content centred. */
  .content table th, .content table td { text-align: center; vertical-align: middle; }

  .backdrop { display: none; }
  @media (max-width: 900px) {
    .sidebar { position: fixed; left: 0; top: 0; z-index: 20; transform: translateX(-100%); transition: transform .2s ease; }
    .shell.open .sidebar { transform: none; }
    .shell.open .backdrop { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 15; }
    .menu-toggle { display: inline-flex; }
    .topbar .user span { display: none; }
  }
</style>
@endpush

@section('body')
<div class="shell" id="shell">
  <aside class="sidebar">
    <a class="logo" href="@yield('brand-url')">
      <img src="{{ asset('branding/logo.png') }}" alt="" />
      @yield('brand-name')
    </a>

    <ul class="menu">
      <li class="menu-label">মেনু</li>
      @yield('menu')
    </ul>

    <div class="sidebar-foot">
      <form method="POST" action="@yield('logout-url')">
        @csrf
        <button type="submit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          লগআউট
        </button>
      </form>
    </div>
  </aside>
  <div class="backdrop" onclick="document.getElementById('shell').classList.remove('open')"></div>

  <div class="main">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:.75rem">
        <button class="menu-toggle" type="button" aria-label="মেনু" onclick="document.getElementById('shell').classList.toggle('open')">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h2>@yield('title')</h2>
      </div>
      <div class="profile" id="profile">
        <button type="button" class="profile-btn user" aria-haspopup="true" aria-expanded="false" aria-label="প্রোফাইল মেনু">
          <span>{{ auth()->user()->name }}@hasSection('user-meta')<small style="display:block;font-size:.8rem;color:var(--muted)">@yield('user-meta')</small>@endif</span>
          <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
          <svg class="caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="profile-menu" role="menu">
          <div class="who">
            <strong>{{ auth()->user()->name }}</strong>
            @hasSection('user-meta')<small>@yield('user-meta')</small>@endif
          </div>
          <form method="POST" action="@yield('logout-url')">
            @csrf
            <button type="submit" role="menuitem">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              লগআউট
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="content">
      @yield('content')
    </main>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (() => {
    const profile = document.getElementById('profile');
    const btn = profile.querySelector('.profile-btn');
    const setOpen = (open) => { profile.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); };
    btn.addEventListener('click', (e) => { e.stopPropagation(); setOpen(!profile.classList.contains('open')); });
    document.addEventListener('click', (e) => { if (!profile.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
  })();
</script>
@endpush
