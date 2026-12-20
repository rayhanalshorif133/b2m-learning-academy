@extends('admin.layouts.app')

@section('title', 'স্টুডেন্টস')

@include('admin.partials.datatables')

@section('content')
  <h1>স্টুডেন্টস</h1>
  <p class="sub">ল্যান্ডিং পেজ থেকে OTP দিয়ে রেজিস্টার করা স্টুডেন্টরা</p>

  <div class="table-card">
    <table id="studentsTable" class="display">
      <thead>
        <tr>
          <th>#</th>
          <th>নাম</th>
          <th>মোবাইল</th>
          <th>ফোন যাচাই</th>
          <th>কোর্স</th>
          <th>রেজিস্ট্রেশন</th>
        </tr>
      </thead>
    </table>
  </div>
@endsection

@push('scripts')
<script>
  new DataTable('#studentsTable', {
    ajax: { url: @json(route('admin.students.index')) },
    order: [[5, 'desc']],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'num dt-center' },
      { data: 'name', name: 'name' },
      { data: 'phone', name: 'phone', className: 'num dt-center' },
      { data: 'verified', name: 'verified', orderable: false, searchable: false },
      { data: 'courses', name: 'courses', orderable: false, searchable: false },
      { data: 'created_at', name: 'created_at', searchable: false, className: 'num dt-center' },
    ],
  });
</script>
@endpush
