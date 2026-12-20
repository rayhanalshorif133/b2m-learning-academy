@extends('admin.layouts.app')

@section('title', 'ইউজারস')

@include('admin.partials.datatables')

@section('content')
  <h1>ইউজারস</h1>
  <p class="sub">সব ইউজার (অ্যাডমিন ও স্টুডেন্ট)</p>

  <div class="table-card">
    <table id="usersTable" class="display">
      <thead>
        <tr>
          <th>#</th>
          <th>নাম</th>
          <th>ইমেইল / ফোন</th>
          <th>রোল</th>
          <th>যোগদান</th>
        </tr>
      </thead>
    </table>
  </div>
@endsection

@push('scripts')
<script>
  new DataTable('#usersTable', {
    ajax: { url: @json(route('admin.users.index')) },
    order: [[4, 'desc']],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'num dt-center' },
      { data: 'name', name: 'name' },
      { data: 'contact', name: 'contact' },
      { data: 'roles', name: 'roles', orderable: false, searchable: false },
      { data: 'created_at', name: 'created_at', searchable: false, className: 'num dt-center' },
    ],
  });
</script>
@endpush
