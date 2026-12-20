@extends('admin.layouts.app')

@section('title', 'কোর্স ভিডিও')

@push('styles')
<style>
  .back { display: inline-block; margin-bottom: 1rem; text-decoration: none; font-weight: 600; }
  .head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
  .head .sub { margin-bottom: 0; }
  .head .actions { display: flex; gap: .5rem; flex-wrap: wrap; }
  .flash { background: #E3F4E8; color: var(--green-700); border: 1px solid #C9EACD; border-radius: 10px; padding: .75rem 1rem; margin-bottom: 1.25rem; font-weight: 500; }
  .card { background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: .8rem 1rem; border-bottom: 1px solid var(--line); }
  th { font-size: .85rem; color: var(--muted); font-weight: 600; background: #FAFCFB; white-space: nowrap; }
  tr:last-child td { border-bottom: 0; }
  td.num { font-variant-numeric: tabular-nums; color: var(--muted); white-space: nowrap; }
  .thumb { position: relative; display: inline-block; width: 128px; aspect-ratio: 16/9; border-radius: 8px; overflow: hidden; background: #000; vertical-align: middle; }
  .thumb img { width: 100%; height: 100%; object-fit: cover; }
  .thumb .dur { position: absolute; right: 4px; bottom: 4px; background: rgba(0,0,0,.8); color: #fff; font: 700 .7rem 'Inter', sans-serif; padding: 1px 4px; border-radius: 4px; }
  .vtitle { max-width: 360px; white-space: normal; line-height: 1.45; }
  .vtitle .ep { display: block; font-size: .8rem; color: var(--green-700); font-weight: 700; margin-bottom: .15rem; }
  .vtitle a { color: var(--ink); text-decoration: none; font-weight: 500; }
  .vtitle a:hover { text-decoration: underline; }
  .badge { display: inline-block; padding: .2rem .6rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
  .badge-ok { background: #E3F4E8; color: var(--green-700); }
  .badge-no { background: #F1F3F2; color: var(--muted); }
  .row-actions { display: inline-flex; gap: .4rem; white-space: nowrap; }
  .btn-sm { display: inline-block; padding: .35rem .8rem; border-radius: 8px; border: 1px solid var(--line); background: #fff; color: var(--green-700); font: 600 .85rem 'Hind Siliguri', 'Inter', sans-serif; text-decoration: none; cursor: pointer; }
  .btn-sm:hover { background: #E9F2EC; }
  .btn-sm.danger { color: var(--danger); }
  .btn-sm.danger:hover { background: #FDECEA; }
  .empty { padding: 2.5rem; text-align: center; color: var(--muted); }
  .empty .btn { margin-top: 1rem; }
</style>
@endpush

@section('content')
  <a class="back" href="{{ route('admin.courses.index') }}">← সব কোর্স</a>

  <div class="head">
    <div>
      <h1>{{ $course->title }}</h1>
      <p class="sub">ভিডিও: {{ $videos->count() }}টি · চালু: {{ $videos->where('is_active', true)->count() }}টি · ল্যান্ডিং পেজে চালু ভিডিওগুলো ক্রম অনুযায়ী দেখাবে।</p>
    </div>
    <div class="actions">
      <a class="btn btn-ghost" href="{{ route('admin.courses.edit', $course) }}">কোর্স এডিট</a>
      <a class="btn btn-primary" href="{{ route('admin.courses.videos.create', $course) }}">+ ভিডিও যোগ করুন</a>
    </div>
  </div>

  @include('admin.partials.flash')

  <div class="card">
    @if ($videos->isEmpty())
      <div class="empty">
        এই কোর্সে এখনো কোনো ভিডিও নেই।<br />
        <a class="btn btn-primary" href="{{ route('admin.courses.videos.create', $course) }}">+ প্রথম ভিডিও যোগ করুন</a>
      </div>
    @else
      <table>
        <thead>
          <tr>
            <th>ক্রম</th>
            <th>ভিডিও</th>
            <th>পর্ব ও টাইটেল</th>
            <th>স্ট্যাটাস</th>
            <th>অ্যাকশন</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($videos as $video)
            <tr>
              <td class="num">{{ $video->sort_order }}</td>
              <td>
                <a class="thumb" href="{{ $video->watchUrl() }}" target="_blank" rel="noopener" title="YouTube-এ দেখুন">
                  <img src="{{ $video->thumbnail() }}" alt="" loading="lazy" />
                  @if ($video->duration)<span class="dur">{{ $video->duration }}</span>@endif
                </a>
              </td>
              <td class="vtitle">
                @if ($video->episode_bn)<span class="ep">{{ $video->episode_bn }}</span>@endif
                <a href="{{ $video->watchUrl() }}" target="_blank" rel="noopener">{{ $video->title }}</a>
              </td>
              <td>
                @if ($video->is_active)
                  <span class="badge badge-ok">চালু</span>
                @else
                  <span class="badge badge-no">বন্ধ</span>
                @endif
              </td>
              <td>
                <div class="row-actions">
                  <a class="btn-sm" href="{{ route('admin.courses.videos.edit', [$course, $video]) }}">এডিট</a>
                  <form method="POST" action="{{ route('admin.courses.videos.destroy', [$course, $video]) }}"
                        onsubmit="return confirm('এই ভিডিওটি ডিলিট করবেন?\n\n{{ addslashes($video->title) }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-sm danger">ডিলিট</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
@endsection
