{{-- Career Impact (info.pptx slide 9): course_completions + job_placements, via window.landingStats. --}}
<section id="career-impact" class="relative scroll-mt-36 overflow-hidden bg-brand-950 py-16 text-white">
  <div class="dots-deco pointer-events-none absolute left-8 top-10 h-20 w-28 opacity-30 invert"></div>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
      <span class="text-xs font-bold uppercase tracking-[0.18em] text-lime-300" data-i18n="ic_kicker">ক্যারিয়ার ইমপ্যাক্ট</span>
      <h2 class="mt-2 font-display text-3xl font-extrabold text-white sm:text-4xl" data-i18n="ic_title">কোর্স থেকে চাকরি</h2>
      <p class="mt-2 text-sm text-white/75 sm:text-base" data-i18n="ic_sub">B2M শিক্ষার্থীরা কীভাবে কোর্সের সাথে চাকরিকে যুক্ত করছে</p>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-12">
      <div class="flex flex-col justify-center rounded-3xl bg-brand-500 p-8 text-center text-white shadow-card lg:col-span-4">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-white/90" data-i18n="ic_total">মোট শিক্ষার্থী</p>
        <p class="mt-3 font-display text-6xl font-extrabold leading-none" data-stat="careerTotal">0</p>
        <p class="mt-4 text-sm leading-relaxed text-white/85" data-i18n="ic_total_d">জন শিক্ষার্থীর B2M কোর্স সম্পন্ন ও চাকরি — দুটোরই রেকর্ড আছে</p>
      </div>

      <div class="grid gap-6 sm:grid-cols-2 lg:col-span-8">
        @foreach ([
          ['learnFirst', 'ic_p1', 'আগে শেখা, তারপর কাজ', ['ic_done', 'কোর্স সম্পন্ন', 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zm-3.5-1.5L7 22l5-3 5 3-1.5-8.5'], ['ic_job', 'চাকরি', 'M3 7h18v13H3zm5 0V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2'], 'bg-brand-500'],
          ['workFirst', 'ic_p2', 'আগে কাজ, তারপর শেখা', ['ic_job', 'চাকরি', 'M3 7h18v13H3zm5 0V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2'], ['ic_done', 'কোর্স সম্পন্ন', 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zm-3.5-1.5L7 22l5-3 5 3-1.5-8.5'], 'bg-amber-400'],
        ] as [$stat, $key, $label, $from, $to, $color])
          <div class="rounded-3xl bg-white p-7 text-ink-900 shadow-card">
            <h3 class="font-display text-lg font-bold text-ink-900" data-i18n="{{ $key }}">{{ $label }}</h3>
            <div class="mt-5 flex items-center gap-3">
              @foreach ([$from, $to] as $n => [$k, $l, $icon])
                @if ($n === 1)
                  <svg class="h-5 w-5 shrink-0 text-ink-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                @endif
                <span class="flex items-center gap-2 rounded-xl bg-mint-50 px-3 py-2 text-sm font-semibold text-ink-700 ring-1 ring-mint-200">
                  <svg class="h-4 w-4 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
                  <span data-i18n="{{ $k }}">{{ $l }}</span>
                </span>
              @endforeach
            </div>
            <p class="mt-6 font-display text-4xl font-extrabold text-ink-900" data-stat="{{ $stat }}">0</p>
            <p class="mt-1 text-sm text-ink-500"><span data-i18n="ic_learners">জন শিক্ষার্থী</span> · <span data-stat-text="{{ $stat }}Pct"></span></p>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $color }}" data-bar="{{ $stat }}" style="width:0"></div></div>
          </div>
        @endforeach

        <p class="rounded-2xl bg-white/10 px-5 py-4 text-center text-sm font-semibold text-white ring-1 ring-white/15 sm:col-span-2" data-stat-text="careerSummary"></p>
      </div>
    </div>
  </div>
</section>
