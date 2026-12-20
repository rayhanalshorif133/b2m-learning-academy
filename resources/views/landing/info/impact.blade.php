{{-- Training Impact: fixed figures from public/demo.pdf ("Evidence of Online Training Beneficiaries",
     dashboard data for 1 May 2025 – 19 Dec 2026). Not from the database: edit the numbers here.
     Elements with data-num get Bangla digits from info/script when the page is in Bangla. --}}
@php
  $funnel = [
    // [i18n key, label, total, male, female, conversion text key, conversion label, conversion %]
    ['im_reg', 'নিবন্ধন', 184858, 144547, 39467, null, null, null],
    ['im_enr', 'ইউনিক এনরোলমেন্ট', 56224, 46420, 9677, 'im_reg_enr', 'নিবন্ধন থেকে এনরোলমেন্ট', '30.41%'],
    ['im_cmp', 'ইউনিক কোর্স সম্পন্ন', 11464, 9652, 1800, 'im_enr_cmp', 'এনরোলমেন্ট থেকে সম্পন্ন', '20.39%'],
  ];
  $fmt = fn ($n) => number_format($n);
  $share = fn ($part, $total) => round($part / $total * 100, 1);
@endphp
<section id="impact" class="scroll-mt-36 bg-white py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid items-end gap-8 lg:grid-cols-12">
      <div class="lg:col-span-7">
        <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600" data-i18n="im_kicker">অনলাইন ট্রেনিং ইমপ্যাক্ট</span>
        <h2 class="mt-2 font-display text-3xl font-extrabold leading-tight text-ink-900 sm:text-4xl" data-i18n="im_title">নিবন্ধন থেকে কোর্স সম্পন্ন — আমাদের শিক্ষার্থীদের যাত্রা</h2>
        <p class="mt-3 text-ink-500" data-i18n="im_sub">প্ল্যাটফর্ম ড্যাশবোর্ডের তথ্য অনুযায়ী, কতজন যুক্ত হয়েছেন, শিখতে শুরু করেছেন এবং কোর্স শেষ করেছেন।</p>
      </div>
      <div class="lg:col-span-5">
        <div class="relative overflow-hidden rounded-3xl bg-brand-900 p-6 text-white shadow-card">
          <div class="dots-deco pointer-events-none absolute right-5 top-5 h-12 w-16 opacity-40 invert"></div>
          <p class="text-xs font-bold uppercase tracking-[0.18em] text-lime-300" data-i18n="im_hero_k">মূল প্রমাণ</p>
          <p class="mt-2 font-display text-5xl font-extrabold leading-none" data-num="56,224">56,224</p>
          <p class="mt-2 text-sm text-white/85" data-i18n="im_hero">জন ইউনিক শিক্ষার্থী কোর্সে এনরোল করেছেন</p>
        </div>
      </div>
    </div>

    {{-- Funnel: three stages, each with its gender split; arrows carry the conversion rate. --}}
    <div class="mt-10 grid gap-4 lg:grid-cols-[1fr_auto_1fr_auto_1fr] lg:items-stretch">
      @foreach ($funnel as $i => [$key, $label, $total, $male, $female, $convKey, $convLabel, $conv])
        @if ($convKey)
          <div class="flex items-center justify-center gap-2 lg:flex-col">
            <svg class="h-6 w-6 rotate-90 text-brand-500 lg:rotate-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            <span class="rounded-full bg-lime-100 px-3 py-1 text-center font-display text-sm font-extrabold text-brand-800" data-num="{{ $conv }}">{{ $conv }}</span>
            <span class="max-w-[7rem] text-center text-[11px] leading-tight text-ink-500" data-i18n="{{ $convKey }}">{{ $convLabel }}</span>
          </div>
        @endif
        <div class="rounded-3xl bg-mint-50 p-6 ring-1 ring-mint-200">
          <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 font-display text-sm font-extrabold text-white shadow-soft" data-num="0{{ $i + 1 }}">0{{ $i + 1 }}</span>
            <h3 class="font-display text-lg font-bold text-ink-900" data-i18n="{{ $key }}">{{ $label }}</h3>
          </div>
          <p class="mt-4 font-display text-4xl font-extrabold text-ink-900" data-num="{{ $fmt($total) }}">{{ $fmt($total) }}</p>

          {{-- Male / female share of the stage total (the rest has no gender on record). --}}
          <div class="mt-4 flex h-2.5 overflow-hidden rounded-full bg-slate-200">
            <div class="h-full bg-brand-600" style="width: {{ $share($male, $total) }}%"></div>
            <div class="h-full bg-amber-400" style="width: {{ $share($female, $total) }}%"></div>
          </div>
          <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
            <div>
              <dt class="flex items-center gap-1.5 text-ink-500"><span class="h-2 w-2 rounded-full bg-brand-600"></span><span data-i18n="im_male">পুরুষ</span></dt>
              <dd class="font-display font-bold text-ink-900"><span data-num="{{ $fmt($male) }}">{{ $fmt($male) }}</span> <span class="text-xs font-semibold text-ink-500">(<span data-num="{{ $share($male, $total) }}%">{{ $share($male, $total) }}%</span>)</span></dd>
            </div>
            <div>
              <dt class="flex items-center gap-1.5 text-ink-500"><span class="h-2 w-2 rounded-full bg-amber-400"></span><span data-i18n="im_female">নারী</span></dt>
              <dd class="font-display font-bold text-ink-900"><span data-num="{{ $fmt($female) }}">{{ $fmt($female) }}</span> <span class="text-xs font-semibold text-ink-500">(<span data-num="{{ $share($female, $total) }}%">{{ $share($female, $total) }}%</span>)</span></dd>
            </div>
          </dl>
        </div>
      @endforeach
    </div>

    {{-- Key ratios from the report. --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
      @foreach ([
        ['30.41%', 'im_r1', 'নিবন্ধিতদের মধ্যে কোর্সে এনরোল করেছেন'],
        ['20.39%', 'im_r2', 'এনরোল করা শিক্ষার্থীদের মধ্যে কোর্স শেষ করেছেন'],
        ['6.2%', 'im_r3', 'মোট নিবন্ধিতদের মধ্যে কোর্স শেষ করেছেন'],
      ] as [$value, $key, $label])
        <div class="flex items-center gap-4 rounded-2xl bg-cream-100 px-5 py-4 ring-1 ring-cream-200">
          <p class="font-display text-2xl font-extrabold text-brand-700" data-num="{{ $value }}">{{ $value }}</p>
          <p class="text-sm leading-snug text-ink-700" data-i18n="{{ $key }}">{{ $label }}</p>
        </div>
      @endforeach
    </div>

    <p class="mt-6 text-center text-xs text-ink-500" data-i18n="im_source">তথ্যসূত্র: অনলাইন ট্রেনিং ড্যাশবোর্ড (EARN Project), রিপোর্টিং সময়কাল ১ মে ২০২৫ – ১৯ ডিসেম্বর ২০২৬</p>
  </div>
</section>
