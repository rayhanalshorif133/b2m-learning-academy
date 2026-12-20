{{-- Language Track & Skills Track + enrollment by course (info.pptx slides 3–4).
     Rows and numbers are rendered by info/script from window.landingStats. --}}
<section id="enrollment" class="scroll-mt-36 bg-white py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
      <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600" data-i18n="it_kicker">কোর্স অনুযায়ী এনরোলমেন্ট</span>
      <h2 class="mt-2 font-display text-3xl font-extrabold text-ink-900 sm:text-4xl" data-i18n="it_title">ভাষা ট্র্যাক ও স্কিল ট্র্যাক</h2>
      <p class="mt-2 text-sm text-ink-500 sm:text-base">
        <span data-stat="courseCount">০</span><span data-i18n="it_sub">টি ফ্রি কোর্স, সবই বাংলায়</span>
      </p>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
      @foreach (['language' => ['it_lang', 'ভাষা ট্র্যাক', 'M4 5h9M8.5 3v2m2.5 0c-.8 3.8-3.4 6.9-6.5 8.5M6.5 9c1 1.8 2.6 3.3 4.5 4.2M12 21l4.5-10L21 21m-7.7-3h6.4'],
                 'skill' => ['it_skill', 'স্কিল ট্র্যাক', 'M13 2 4 14h7l-1 8 9-12h-7l1-8z']] as $track => [$key, $label, $icon])
        <div class="rounded-3xl bg-cream-50 p-6 shadow-soft ring-1 ring-slate-200 sm:p-7">
          <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-500 text-white shadow-soft">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
            </span>
            <h3 class="font-display text-xl font-bold text-ink-900" data-i18n="{{ $key }}">{{ $label }}</h3>
          </div>
          <ul class="mt-5 space-y-4" data-track-rows="{{ $track }}"></ul>
          <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-sm">
            <span class="font-semibold text-ink-700" data-i18n="it_total">ট্র্যাকের মোট এনরোলমেন্ট</span>
            <span class="font-display text-lg font-extrabold text-brand-700" data-track-total="{{ $track }}">0</span>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs text-ink-500">
      <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-brand-500"></span><span data-i18n="it_leg_video">ভিডিও সিরিজ আছে</span></span>
      <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span><span data-i18n="it_leg_soon">ভিডিও শীঘ্রই আসছে</span></span>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-3">
      <div class="rounded-2xl bg-brand-900 p-6 text-white shadow-card">
        <p class="font-display text-4xl font-extrabold text-lime-300" data-stat="topCount">0</p>
        <p class="mt-2 text-sm text-white/85" data-stat-text="top"></p>
      </div>
      <div class="rounded-2xl bg-mint-50 p-6 ring-1 ring-mint-200">
        <p class="font-display text-4xl font-extrabold text-brand-700" data-stat="soonAvg">0</p>
        <p class="mt-2 text-sm text-ink-700" data-stat-text="soon"></p>
      </div>
      <div class="rounded-2xl bg-mint-50 p-6 ring-1 ring-mint-200">
        <p class="font-display text-4xl font-extrabold text-brand-700" data-stat="coursesPerStudent">0</p>
        <p class="mt-2 text-sm text-ink-700" data-i18n="it_cps">প্রতি শিক্ষার্থী গড়ে কোর্স: বেশিরভাগ শিক্ষার্থী একাধিক কোর্সে যুক্ত</p>
      </div>
    </div>
  </div>
</section>
