@once
@push('styles')
<style>
  .flash { background: #E3F4E8; color: var(--green-700); border: 1px solid #C9EACD; border-radius: 10px; padding: .75rem 1rem; margin-bottom: 1.25rem; font-weight: 500; }
  .flash-info { background: #EAF0FB; color: #1D4ED8; border-color: #C7D7F5; }
  .courses { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; }
  .course { background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; }
  .course-top { background: linear-gradient(135deg, var(--green-700), var(--green-900)); color: #fff; padding: 1.1rem 1.25rem; position: relative; }
  .course-top.language { background: linear-gradient(135deg, #0E4B4F, #082A2D); }
  .course-top .tags { display: flex; gap: .4rem; margin-bottom: .6rem; }
  .tag { font-size: .75rem; font-weight: 600; padding: .15rem .55rem; border-radius: 999px; background: rgba(255,255,255,.15); }
  .tag-free { background: #BEF264; color: #14532D; }
  .course-top h3 { font-size: 1.1rem; }
  .course-body { padding: 1rem 1.25rem 1.25rem; display: flex; flex-direction: column; gap: 1rem; flex: 1; }
  .course-body p { color: var(--muted); font-size: .93rem; line-height: 1.6; flex: 1; }
  .course-body form, .course-body .btn { width: 100%; }
  .course-body .btn { padding: .7rem 1rem; }
  .enrolled { display: flex; align-items: center; justify-content: center; gap: .4rem; padding: .7rem 1rem; border-radius: 10px; background: #E3F4E8; color: var(--green-700); font-weight: 600; }
  .enrolled svg { width: 18px; height: 18px; }
  .meta { font-size: .85rem; color: var(--muted); }
  .meta.soon { text-align: center; color: #C2410C; font-weight: 600; }
  .btn.watch svg { width: 18px; height: 18px; }
  .empty-box { background: #fff; border: 1px dashed var(--line); border-radius: 14px; padding: 2.5rem 1.5rem; text-align: center; color: var(--muted); }
  .empty-box .btn { margin-top: 1rem; }
</style>
@endpush
@endonce
