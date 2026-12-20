{{-- "Academy at a Glance" (info.pptx slides 1–2). Numbers: window.landingStats, filled by info/script. --}}
<section id="about" class="scroll-mt-36 bg-white py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600" data-i18n="ig_kicker">এক নজরে B2M</span>
        <h2 class="mt-2 font-display text-3xl font-extrabold leading-tight text-ink-900 sm:text-4xl">
          <span class="block" data-i18n="ig_t1">শূন্য থেকে শিখুন, সহজ বাংলায় —</span>
          <span class="block text-brand-600" data-i18n="ig_t2">প্রথম ক্লাস থেকে ক্যারিয়ার পর্যন্ত</span>
        </h2>
        <p class="mt-3 text-ink-500" data-i18n="ig_sub">ভাষা ও ক্যারিয়ার স্কিলের জন্য বাংলা-প্রথম লার্নিং প্ল্যাটফর্ম</p>

        <div class="mt-7 grid gap-4 sm:grid-cols-2">
          <div class="rounded-2xl bg-mint-50 p-5 ring-1 ring-mint-200">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 text-white shadow-soft">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.83 5.48 9.25 5 7.5 5S4.17 5.48 3 6.25v13C4.17 18.48 5.75 18 7.5 18s3.33.48 4.5 1.25m0-13C13.17 5.48 14.75 5 16.5 5s3.33.48 4.5 1.25v13C19.83 18.48 18.25 18 16.5 18s-3.33.48-4.5 1.25"/></svg>
              </span>
              <h3 class="font-display text-lg font-bold text-ink-900" data-i18n="ig_offer_t">আমরা যা দিচ্ছি</h3>
            </div>
            <p class="mt-3 text-sm leading-relaxed text-ink-700" data-i18n="ig_offer_d">জাপানি, কোরিয়ান, আরবি ও ইংরেজির পাশাপাশি কম্পিউটার, ডিজিটাল, ক্যারিয়ার ও স্টাডি স্কিলের ফ্রি কোর্স — YouTube-এ ভিডিও ক্লাসসহ।</p>
          </div>
          <div class="rounded-2xl bg-mint-50 p-5 ring-1 ring-mint-200">
            <div class="flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-700 text-white shadow-soft">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></svg>
              </span>
              <h3 class="font-display text-lg font-bold text-ink-900" data-i18n="ig_goal_t">আমাদের লক্ষ্য</h3>
            </div>
            <p class="mt-3 text-sm leading-relaxed text-ink-700" data-i18n="ig_goal_d">বাংলাদেশি শিক্ষার্থীদের দেশে ও বিদেশে পড়াশোনা ও কাজের জন্য একদম শূন্য থেকে প্রস্তুত করা।</p>
          </div>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="relative overflow-hidden rounded-3xl bg-brand-900 p-6 text-white shadow-card sm:p-8">
          <div class="dots-deco pointer-events-none absolute right-6 top-6 h-16 w-20 opacity-40 invert"></div>
          <div class="grid gap-4 sm:grid-cols-3">
            @foreach ([
              ['students', 'ig_s1', 'নিবন্ধিত শিক্ষার্থী', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm13 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
              ['enrollments', 'ig_s2', 'কোর্স এনরোলমেন্ট', 'M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zm20 0h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z'],
              ['completions', 'ig_s3', 'কোর্স সম্পন্ন', 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zm-3.5-1.5L7 22l5-3 5 3-1.5-8.5'],
            ] as [$stat, $key, $label, $icon])
              <div class="rounded-2xl bg-white/10 p-4 text-center ring-1 ring-white/10">
                <svg class="mx-auto h-8 w-8 text-lime-300" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
                <p class="mt-3 font-display text-3xl font-extrabold leading-none" data-stat="{{ $stat }}">0</p>
                <p class="mt-2 text-xs text-white/80" data-i18n="{{ $key }}">{{ $label }}</p>
              </div>
            @endforeach
          </div>
          <p class="mt-6 text-center text-sm text-white/85">
            <span data-i18n="ig_cps_pre">প্রতি শিক্ষার্থী গড়ে</span>
            <strong class="font-display text-lg text-lime-300" data-stat="coursesPerStudent">0</strong>
            <span data-i18n="ig_cps_post">টি কোর্সে এনরোল করেছে</span>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
