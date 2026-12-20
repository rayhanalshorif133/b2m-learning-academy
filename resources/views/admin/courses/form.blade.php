@extends('admin.layouts.app')

@section('title', $course->exists ? 'কোর্স এডিট' : 'নতুন কোর্স')

@push('styles')
<style>
  .back { display: inline-block; margin-bottom: 1rem; text-decoration: none; font-weight: 600; }
  .form-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1.5rem; max-width: 760px; }
  .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 1.25rem; }
  .full { grid-column: 1 / -1; }
  label.lbl { display: block; font-weight: 600; margin-bottom: .4rem; }
  .hint { color: var(--muted); font-size: .85rem; margin-top: .3rem; }
  .field input[type=text], .field input[type=number], .field select, .field textarea {
    width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: .7rem .9rem; background: #fff;
    font: 400 1rem 'Hind Siliguri', 'Inter', sans-serif; color: var(--ink);
  }
  .field textarea { min-height: 120px; resize: vertical; line-height: 1.6; }
  .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(47,168,79,.18); }
  .field.has-error input, .field.has-error textarea, .field.has-error select { border-color: var(--danger); }
  .error { color: var(--danger); font-size: .88rem; margin-top: .3rem; }
  .checks { display: flex; gap: 1.5rem; flex-wrap: wrap; }
  .check { display: flex; align-items: center; gap: .5rem; cursor: pointer; font-weight: 500; }
  .check input { width: 18px; height: 18px; accent-color: var(--green-700); }
  .actions { display: flex; gap: .75rem; margin-top: 1.5rem; }
  .info { color: var(--muted); font-size: .92rem; margin-bottom: 1.25rem; }
  @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
  <a class="back" href="{{ route('admin.courses.index') }}">← সব কোর্স</a>
  <h1>{{ $course->exists ? 'কোর্স এডিট' : 'নতুন কোর্স' }}</h1>
  <p class="sub">{{ $course->exists ? $course->title : 'নতুন কোর্সের তথ্য দিন।' }}</p>

  <form class="form-card" method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
    @csrf
    @if ($course->exists)
      @method('PUT')
      <p class="info">এই কোর্সে এনরোল করেছে: <strong>{{ number_format($course->students_count) }}</strong> জন স্টুডেন্ট ·
        <a href="{{ route('admin.courses.videos.index', $course) }}">ভিডিও ম্যানেজ করুন ({{ $course->videos()->count() }}টি) →</a></p>
    @endif

    <div class="grid">
      <div class="field full @error('title') has-error @enderror">
        <label class="lbl" for="title">কোর্সের নাম *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required maxlength="255" placeholder="যেমন: জাপানি কোর্স (Japanese)" />
        @error('title')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field full @error('description') has-error @enderror">
        <label class="lbl" for="description">বিবরণ</label>
        <textarea id="description" name="description" maxlength="2000" placeholder="কোর্সে কী কী শেখানো হবে...">{{ old('description', $course->description) }}</textarea>
        @error('description')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field full @error('youtube_playlist') has-error @enderror">
        <label class="lbl" for="youtube_playlist">YouTube প্লেলিস্ট লিংক</label>
        <input type="text" id="youtube_playlist" name="youtube_playlist" maxlength="500"
               value="{{ old('youtube_playlist', $course->youtube_playlist_id ? 'https://www.youtube.com/playlist?list='.$course->youtube_playlist_id : '') }}"
               placeholder="https://www.youtube.com/playlist?list=PL..." />
        <div class="hint">ঐচ্ছিক। ল্যান্ডিং পেজে "সব ভিডিও দেখুন" বাটন এই প্লেলিস্টে যাবে।</div>
        @error('youtube_playlist')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field @error('slug') has-error @enderror">
        <label class="lbl" for="slug">স্লাগ (URL)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $course->slug) }}" maxlength="255" placeholder="japanese" />
        <div class="hint">ইংরেজিতে, যেমন <code>japanese</code>। খালি রাখলে নিজে থেকে তৈরি হবে।</div>
        @error('slug')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field @error('category') has-error @enderror">
        <label class="lbl" for="category">ক্যাটাগরি *</label>
        <select id="category" name="category">
          <option value="language" @selected(old('category', $course->category) === 'language')>ভাষা (Language)</option>
          <option value="skill" @selected(old('category', $course->category) === 'skill')>স্কিল (Skill)</option>
        </select>
        @error('category')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field @error('sort_order') has-error @enderror">
        <label class="lbl" for="sort_order">দেখানোর ক্রম *</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $course->sort_order) }}" min="0" max="9999" required />
        <div class="hint">ছোট সংখ্যা আগে দেখাবে।</div>
        @error('sort_order')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="field">
        <span class="lbl">অপশন</span>
        <div class="checks">
          <label class="check"><input type="checkbox" name="is_free" value="1" @checked(old('is_free', $course->is_free)) /> ফ্রি কোর্স</label>
          <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active)) /> চালু (স্টুডেন্টরা দেখবে)</label>
        </div>
      </div>
    </div>

    <div class="actions">
      <button type="submit" class="btn btn-primary">{{ $course->exists ? 'আপডেট করুন' : 'কোর্স যোগ করুন' }}</button>
      <a class="btn btn-ghost" href="{{ route('admin.courses.index') }}">বাতিল</a>
    </div>
  </form>
@endsection
