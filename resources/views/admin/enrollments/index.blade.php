@extends('admin.layouts.app')

@section('title', 'এনরোলমেন্ট')

@include('admin.partials.datatables')

@section('content')
  <h1>এনরোলমেন্ট</h1>
  <p class="sub">কোন স্টুডেন্ট কোন কোর্সে এনরোল করেছে</p>

  <div class="table-card">
    <table id="enrollmentsTable" class="display">
      <thead>
        <tr>
          <th>#</th>
          <th>স্টুডেন্ট</th>
          <th>মোবাইল</th>
          <th>কোর্স</th>
          <th>এনরোলের সময়</th>
        </tr>
      </thead>
    </table>
  </div>
@endsection

@push('scripts')
<script>
  new DataTable('#enrollmentsTable', {
    ajax: { url: @json(route('admin.enrollments.index')) },
    order: [[4, 'desc']],
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'num dt-center' },
      { data: 'student_name', name: 'student_name' },
      { data: 'student_phone', name: 'student_phone', className: 'num dt-center' },
      { data: 'course_title', name: 'course_title' },
      { data: 'created_at', name: 'created_at', searchable: false, className: 'num dt-center' },
    ],
  });
</script>
@endpush
