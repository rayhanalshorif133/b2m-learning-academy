{{-- Shared DataTables assets, theme and defaults for admin tables (Yajra server-side). --}}
@once
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.min.css" />
<style>
  .table-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 1rem 1.25rem; }
  div.dt-container { font-size: .95rem; color: var(--ink); }
  div.dt-container .dt-layout-row { margin: .75rem 0; }
  div.dt-container .dt-search input,
  div.dt-container .dt-length select {
    border: 1px solid var(--line); border-radius: 10px; padding: .5rem .8rem; background: #fff;
    font: 400 .95rem 'Hind Siliguri', 'Inter', sans-serif; color: var(--ink);
  }
  div.dt-container .dt-search input { min-width: 240px; margin-left: .5rem; }
  div.dt-container .dt-search input:focus,
  div.dt-container .dt-length select:focus { outline: none; border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(47,168,79,.18); }
  table.dataTable { border-collapse: collapse !important; width: 100% !important; }
  table.dataTable thead th {
    background: #FAFCFB; color: var(--muted); font-size: .85rem; font-weight: 600;
    border-bottom: 1px solid var(--line) !important; padding: .8rem 1.75rem !important; text-align: center !important;
  }
  table.dataTable tbody td { padding: .8rem 1rem !important; vertical-align: middle; border-top: 1px solid var(--line); text-align: center !important; white-space: nowrap; }
  table.dataTable.stripe > tbody > tr:nth-child(odd) > *, table.dataTable.display > tbody > tr:nth-child(odd) > * { box-shadow: none; }
  table.dataTable tbody tr:hover > * { background: #F6FAF7 !important; box-shadow: none !important; }
  table.dataTable thead th .dt-column-header { justify-content: center; }
  table.dataTable td.num { font-variant-numeric: tabular-nums; color: var(--muted); }
  div.dt-container .dt-info { color: var(--muted); }
  div.dt-container .dt-paging .dt-paging-button {
    border: 1px solid var(--line) !important; border-radius: 8px !important; background: #fff !important;
    color: var(--ink) !important; margin-left: .3rem; padding: .4rem .75rem !important; min-width: 38px;
  }
  div.dt-container .dt-paging .dt-paging-button:hover:not(.disabled) { background: #E9F2EC !important; color: var(--ink) !important; }
  div.dt-container .dt-paging .dt-paging-button.current,
  div.dt-container .dt-paging .dt-paging-button.current:hover { background: var(--green-700) !important; border-color: var(--green-700) !important; color: #fff !important; }
  div.dt-container .dt-paging .dt-paging-button.disabled { color: #A9B5AE !important; }
  div.dt-processing > div:last-child > div { background: var(--green-500) !important; }
  .badge { display: inline-block; padding: .2rem .6rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
  .badge-admin, .badge-ok { background: #E3F4E8; color: var(--green-700); }
  .badge-students { background: #EAF0FB; color: #1D4ED8; }
  .badge-none, .badge-no { background: #F1F3F2; color: var(--muted); }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script>
  $.extend(true, DataTable.defaults, {
    processing: true,
    serverSide: true,
    responsive: true,
    pageLength: 15,
    searchDelay: 600, // large tables: search once typing pauses, not on every key
    lengthMenu: [10, 15, 25, 50, 100],
    order: [],
    // Every column centred (header + body), using DataTables' own alignment classes.
    columnDefs: [{ targets: '_all', className: 'dt-center' }],
    ajax: { headers: { 'X-Requested-With': 'XMLHttpRequest' } },
    language: {
      search: 'খুঁজুন:',
      searchPlaceholder: 'নাম, ফোন...',
      lengthMenu: 'প্রতি পেজে _MENU_ টি',
      info: 'মোট _TOTAL_ টির মধ্যে _START_–_END_',
      infoEmpty: 'কোনো ডাটা নেই',
      infoFiltered: '(মোট _MAX_ টি থেকে ফিল্টার করা)',
      zeroRecords: 'কিছু পাওয়া যায়নি',
      emptyTable: 'এখনো কোনো ডাটা নেই',
      processing: 'লোড হচ্ছে...',
      paginate: { first: '«', last: '»', next: '›', previous: '‹' },
    },
  });
</script>
@endpush
@endonce
