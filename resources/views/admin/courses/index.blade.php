@extends('admin.layouts.app')

@section('title', 'কোর্স')

@include('admin.partials.datatables')

@push('styles')
<style>
  .head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
  .head .sub { margin-bottom: 0; }
  .flash { background: #E3F4E8; color: var(--green-700); border: 1px solid #C9EACD; border-radius: 10px; padding: .75rem 1rem; margin-bottom: 1.25rem; font-weight: 500; }
  .btn-sm { display: inline-block; padding: .35rem .8rem; border-radius: 8px; border: 1px solid var(--line); background: #fff; color: var(--green-700); font-weight: 600; font-size: .85rem; text-decoration: none; }
  .btn-sm:hover { background: #E9F2EC; }
  .row-actions { display: inline-flex; gap: .4rem; }
</style>
@endpush

@section('content')
  <div class="head">
    <div>
      <h1>কোর্স</h1>
      <p class="sub">কোর্স যোগ ও এডিট করুন। "বন্ধ" কোর্স স্টুডেন্টরা দেখতে পায় না।</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">+ নতুন কোর্স</a>
  </div>

  @include('admin.partials.flash')

  <div class="table-card">
    <table id="coursesTable" class="display">
      <thead>
        <tr>
          <th>#</th>
          <th>কোর্সের নাম</th>
          <th>স্লাগ</th>
          <th>ক্যাটাগরি</th>
          <th>ফি</th>
          <th>স্ট্যাটাস</th>
          <th>স্টুডেন্ট</th>
          <th>ভিডিও</th>
          <th>ক্রম</th>
          <th>অ্যাকশন</th>
        </tr>
      </thead>
    </table>
  </div>
@endsection

@push('scripts')
<script>
  new DataTable('#coursesTable', {
    ajax: { url: @json(route('admin.courses.index')) },
    order: [[8, 'asc']],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'num dt-center' },
      { data: 'title', name: 'title' },
      { data: 'slug', name: 'slug' },
      { data: 'category', name: 'category', searchable: false },
      { data: 'is_free', name: 'is_free', searchable: false },
      { data: 'is_active', name: 'is_active', searchable: false },
      { data: 'students_count', name: 'students_count', searchable: false, className: 'num dt-center', render: n => Number(n).toLocaleString('en-US') },
      { data: 'videos_count', name: 'videos_count', searchable: false, className: 'num dt-center' },
      { data: 'sort_order', name: 'sort_order', searchable: false, className: 'num dt-center' },
      { data: 'action', name: 'action', orderable: false, searchable: false },
    ],
  });
</script>
@endpush
