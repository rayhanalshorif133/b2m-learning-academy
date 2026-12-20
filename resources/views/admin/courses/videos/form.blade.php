@extends('admin.layouts.app')

@section('title', $video->exists ? 'ভিডিও এডিট' : 'ভিডিও যোগ')

@push('styles')
<style>
  .back { display: inline-block; margin-bottom: 1rem; text-decoration: none; font-weight: 600; }
  .layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 1.25rem; align-items: start; max-width: 1100px; }
  .form-card, .preview-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.5rem; }
  .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 1.25rem; }
  .full { grid-column: 1 / -1; }
  label.lbl { display: block; font-weight: 600; margin-bottom: .4rem; }
  .hint { color: var(--muted); font-size: .85rem; margin-top: .3rem; }
  .field input[type=text], .field input[type=url], .field input[type=number] {
    width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: .7rem .9rem; background: #fff;
    font: 400 1rem 'Hind Siliguri', 'Inter', sans-serif; color: var(--ink);
  }
  .field input:focus { outline: none; border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(47,168,79,.18); }
  .field.has-error input { border-color: var(--danger); }
  .error { color: var(--danger); font-size: .88rem; margin-top: .3rem; }
  .check { display: flex; align-items: center; gap: .5rem; cursor: pointer; font-weight: 500; }
  .check input { width: 18px; height: 18px; accent-color: var(--green-700); }
  .actions { display: flex; gap: .75rem; margin-top: 1.5rem; flex-wrap: wrap; }
  .preview-card h3 { font-size: 1rem; margin-bottom: .75rem; }
  .player { aspect-ratio: 16/9; border-radius: 10px; overflow: hidden; background: #0f1a14; display: grid; place-items: center; color: rgba(255,255,255,.6); font-size: .9rem; text-align: center; padding: 1rem; }
  .player iframe { width: 100%; height: 100%; border: 0; }
  .preview-card .yt-id { margin-top: .6rem; font: 500 .85rem 'Inter', sans-serif; color: var(--muted); word-break: break-all; }
  @media (max-width: 960px) { .layout { grid-template-columns: 1fr; } }
  @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
  <a class="back" href="{{ route('admin.courses.videos.index', $course) }}">← {{ $course->title }} – ভিডিও</a>
  <h1>{{ $video->exists ? 'ভিডিও এডিট' : 'নতুন ভিডিও যোগ' }}</h1>
  <p class="sub">YouTube ভিডিওর লিংক দিন। টাইটেল খালি রাখলে YouTube থেকে নিজে থেকেই নেওয়া হবে।</p>

  <div class="layout">
    <form class="form-card" method="POST"
          action="{{ $video->exists ? route('admin.courses.videos.update', [$course, $video]) : route('admin.courses.videos.store', $course) }}">
      @csrf
      @if ($video->exists) @method('PUT') @endif

      <div class="grid">
        <div class="field full @error('youtube_url') has-error @enderror">
          <label class="lbl" for="youtube_url">YouTube লিংক *</label>
          <input type="text" id="youtube_url" name="youtube_url" required maxlength="500"
                 value="{{ old('youtube_url', $video->exists ? $video->watchUrl() : '') }}"
                 placeholder="https://www.youtube.com/watch?v=... অথবা https://youtu.be/..." />
          <div class="hint">watch, youtu.be, shorts, embed — যেকোনো YouTube লিংক চলবে।</div>
          @error('youtube_url')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field full @error('title') has-error @enderror">
          <label class="lbl" for="title">ভিডিও টাইটেল</label>
          <input type="text" id="title" name="title" maxlength="255" value="{{ old('title', $video->title) }}" placeholder="খালি রাখলে YouTube থেকে নেওয়া হবে" />
          @error('title')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field @error('episode_bn') has-error @enderror">
          <label class="lbl" for="episode_bn">পর্বের নাম (বাংলা)</label>
          <input type="text" id="episode_bn" name="episode_bn" maxlength="255" value="{{ old('episode_bn', $video->episode_bn) }}" placeholder="লেসন ১ · সম্ভাষণ ও পরিচয়" />
          @error('episode_bn')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field @error('episode_en') has-error @enderror">
          <label class="lbl" for="episode_en">পর্বের নাম (English)</label>
          <input type="text" id="episode_en" name="episode_en" maxlength="255" value="{{ old('episode_en', $video->episode_en) }}" placeholder="Lesson 1 · Greetings" />
          @error('episode_en')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field @error('duration') has-error @enderror">
          <label class="lbl" for="duration">ভিডিওর সময়</label>
          <input type="text" id="duration" name="duration" maxlength="10" value="{{ old('duration', $video->duration) }}" placeholder="2:14" />
          @error('duration')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field @error('sort_order') has-error @enderror">
          <label class="lbl" for="sort_order">ক্রম *</label>
          <input type="number" id="sort_order" name="sort_order" min="0" max="9999" required value="{{ old('sort_order', $video->sort_order) }}" />
          <div class="hint">ছোট সংখ্যা আগে দেখাবে।</div>
          @error('sort_order')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field full">
          <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $video->is_active)) /> চালু (ল্যান্ডিং পেজে দেখাবে)</label>
        </div>
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-primary">{{ $video->exists ? 'আপডেট করুন' : 'ভিডিও যোগ করুন' }}</button>
        <a class="btn btn-ghost" href="{{ route('admin.courses.videos.index', $course) }}">বাতিল</a>
      </div>
    </form>

    <aside class="preview-card">
      <h3>প্রিভিউ</h3>
      <div class="player" id="player">লিংক দিলে এখানে ভিডিও দেখা যাবে</div>
      <div class="yt-id" id="ytId"></div>
    </aside>
  </div>
@endsection

@push('scripts')
<script>
  (() => {
    const input = document.getElementById('youtube_url');
    const player = document.getElementById('player');
    const idEl = document.getElementById('ytId');
    let current = null;
    // Same rules as App\Support\YouTube::videoId()
    function videoId(v) {
      v = v.trim();
      if (/^[A-Za-z0-9_-]{11}$/.test(v)) return v;
      const m = v.match(/^(?:https?:\/\/)?(?:www\.|m\.|music\.)?(?:youtube\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i);
      return m ? m[1] : null;
    }
    function render() {
      const id = videoId(input.value);
      if (id === current) return;
      current = id;
      if (id) {
        player.innerHTML = `<iframe src="https://www.youtube-nocookie.com/embed/${id}" title="YouTube preview" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>`;
        idEl.textContent = 'Video ID: ' + id;
      } else {
        player.textContent = input.value.trim() ? 'এটি সঠিক YouTube লিংক নয়' : 'লিংক দিলে এখানে ভিডিও দেখা যাবে';
        idEl.textContent = '';
      }
    }
    input.addEventListener('input', render);
    render();
  })();
</script>
@endpush
