@extends('student.layouts.app')

@section('title', $course->title)

@push('styles')
<style>
  .back { display: inline-block; margin-bottom: 1rem; text-decoration: none; font-weight: 600; }
  .learn { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 1.25rem; align-items: start; }
  .player-card, .list-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
  .player { aspect-ratio: 16/9; background: #000; }
  .player iframe { width: 100%; height: 100%; border: 0; display: block; }
  .now { padding: 1.1rem 1.25rem 1.25rem; }
  .now .ep { color: var(--green-700); font-weight: 700; font-size: .9rem; }
  .now h2 { font-size: 1.25rem; margin: .3rem 0 .9rem; line-height: 1.4; }
  .now .nav { display: flex; gap: .5rem; flex-wrap: wrap; }
  .now .nav .btn { padding: .55rem 1rem; font-size: .95rem; }
  .now .nav .btn[disabled] { opacity: .45; cursor: not-allowed; }
  .list-card .list-head { padding: 1rem 1.25rem; border-bottom: 1px solid var(--line); }
  .list-card .list-head h3 { font-size: 1.05rem; }
  .list-card .list-head p { color: var(--muted); font-size: .88rem; margin-top: .15rem; }
  .vlist { list-style: none; max-height: 70vh; overflow-y: auto; }
  .vitem { display: flex; gap: .75rem; align-items: flex-start; width: 100%; text-align: left; padding: .75rem 1rem; border: 0; border-bottom: 1px solid var(--line); background: #fff; cursor: pointer; font: inherit; color: inherit; }
  .vitem:hover { background: #F6FAF7; }
  .vitem.active { background: #E3F4E8; }
  .vitem .no { flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%; background: #F1F3F2; color: var(--muted); display: grid; place-items: center; font: 700 .78rem 'Inter', sans-serif; margin-top: .15rem; }
  .vitem.active .no { background: var(--green-700); color: #fff; }
  .vitem .thumb { position: relative; flex-shrink: 0; width: 104px; aspect-ratio: 16/9; border-radius: 6px; overflow: hidden; background: #000; }
  .vitem .thumb img { width: 100%; height: 100%; object-fit: cover; }
  .vitem .thumb .dur { position: absolute; right: 3px; bottom: 3px; background: rgba(0,0,0,.8); color: #fff; font: 700 .65rem 'Inter', sans-serif; padding: 0 3px; border-radius: 3px; }
  .vitem .txt { min-width: 0; font-size: .88rem; line-height: 1.4; }
  .vitem .txt .ep { display: block; color: var(--green-700); font-weight: 700; font-size: .78rem; }
  .vitem .txt .t { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .empty-box { background: #fff; border: 1px dashed var(--line); border-radius: 14px; padding: 3rem 1.5rem; text-align: center; color: var(--muted); }
  .empty-box .big { font-size: 2.5rem; margin-bottom: .5rem; }
  @media (max-width: 1000px) { .learn { grid-template-columns: 1fr; } .vlist { max-height: none; } }
</style>
@endpush

@section('content')
  <a class="back" href="{{ route('student.courses.mine') }}">← আমার কোর্স</a>
  <h1>{{ $course->title }}</h1>
  <p class="sub">{{ $videos->count() }}টি ভিডিও ক্লাস</p>

  @if ($videos->isEmpty())
    <div class="empty-box">
      <div class="big">⏳</div>
      এই কোর্সের ভিডিও শীঘ্রই আসছে। ভিডিও যোগ হলে এখানে দেখতে পাবেন।
    </div>
  @else
    <div class="learn">
      <div class="player-card">
        <div class="player">
          <iframe id="player"
                  src="https://www.youtube-nocookie.com/embed/{{ $current->youtube_id }}?rel=0&modestbranding=1"
                  title="{{ $current->title }}"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                  referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <div class="now">
          <div class="ep" id="nowEp">{{ $current->episode_bn }}</div>
          <h2 id="nowTitle">{{ $current->title }}</h2>
          <div class="nav">
            <button type="button" class="btn btn-ghost" id="prevBtn">← আগের ভিডিও</button>
            <button type="button" class="btn btn-primary" id="nextBtn">পরের ভিডিও →</button>
            <a class="btn btn-ghost" id="ytLink" href="{{ $current->watchUrl() }}" target="_blank" rel="noopener">YouTube-এ দেখুন ↗</a>
          </div>
        </div>
      </div>

      <aside class="list-card">
        <div class="list-head">
          <h3>ভিডিও তালিকা</h3>
          <p>{{ $videos->count() }}টি ক্লাস · ক্রম অনুযায়ী দেখুন</p>
        </div>
        <ol class="vlist">
          @foreach ($videos as $i => $video)
            <li>
              <button type="button" class="vitem {{ $video->is($current) ? 'active' : '' }}" data-index="{{ $i }}"
                      @if ($video->is($current)) aria-current="true" @endif>
                <span class="no">{{ $i + 1 }}</span>
                <span class="thumb">
                  <img src="{{ $video->thumbnail() }}" alt="" loading="lazy" />
                  @if ($video->duration)<span class="dur">{{ $video->duration }}</span>@endif
                </span>
                <span class="txt">
                  @if ($video->episode_bn)<span class="ep">{{ $video->episode_bn }}</span>@endif
                  <span class="t">{{ $video->title }}</span>
                </span>
              </button>
            </li>
          @endforeach
        </ol>
      </aside>
    </div>
  @endif
@endsection

@if ($videos->isNotEmpty())
@push('scripts')
<script>
  (() => {
    const videos = @json($playlist);
    let index = {{ (int) $currentIndex }};
    const player = document.getElementById('player');
    const items = document.querySelectorAll('.vitem');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    function show(i, autoplay) {
      index = i;
      const v = videos[i];
      player.src = `https://www.youtube-nocookie.com/embed/${v.id}?rel=0&modestbranding=1${autoplay ? '&autoplay=1' : ''}`;
      player.title = v.title;
      document.getElementById('nowEp').textContent = v.ep;
      document.getElementById('nowTitle').textContent = v.title;
      document.getElementById('ytLink').href = v.url;
      items.forEach((el, n) => { el.classList.toggle('active', n === i); n === i ? el.setAttribute('aria-current', 'true') : el.removeAttribute('aria-current'); });
      prevBtn.disabled = i === 0;
      nextBtn.disabled = i === videos.length - 1;
      const url = new URL(location.href); url.searchParams.set('v', v.id); history.replaceState(null, '', url);
    }

    items.forEach(el => el.addEventListener('click', () => {
      show(Number(el.dataset.index), true);
      if (window.innerWidth <= 1000) player.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }));
    prevBtn.addEventListener('click', () => index > 0 && show(index - 1, true));
    nextBtn.addEventListener('click', () => index < videos.length - 1 && show(index + 1, true));
    prevBtn.disabled = index === 0;
    nextBtn.disabled = index === videos.length - 1;
  })();
</script>
@endpush
@endif
