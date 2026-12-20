{{-- How Students Learn + Student Panel (info.pptx slides 6 and 8). --}}
@php($isStudent = auth()->check() && auth()->user()->hasRole('students'))
<section id="how-it-works" class="scroll-mt-36 bg-cream-100 py-16">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
      <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600" data-i18n="il_kicker">কীভাবে শিখবেন</span>
      <h2 class="mt-2 font-display text-3xl font-extrabold text-ink-900 sm:text-4xl" data-i18n="il_title">মাত্র ৪ ধাপে শুরু করুন</h2>
      <p class="mt-2 text-sm text-ink-500 sm:text-base" data-i18n="il_sub">ল্যান্ডিং পেজ থেকে ভিডিও প্লেয়ার পর্যন্ত — খুব সহজে</p>
    </div>

    <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      @foreach ([
        ['il_s1', 'ফোন OTP দিয়ে সাইন আপ', 'il_s1d', 'ল্যান্ডিং পেজে নাম ও মোবাইল নম্বর দিন, এক-বারের SMS কোড দিয়ে নিশ্চিত করুন।', 'M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm4 16h2'],
        ['il_s2', 'কোর্সে এনরোল করুন', 'il_s2d', 'স্টুডেন্ট পোর্টালে এক ক্লিকেই এনরোল। এখন সব কোর্সই ফ্রি।', 'M12 5v14m-7-7h14'],
        ['il_s3', 'ভিডিও ক্লাস দেখুন', 'il_s3d', 'বিল্ট-ইন প্লেয়ারে পুরো লেসন তালিকা, আগের ও পরের ভিডিও বাটনসহ।', 'M3 5h18v14H3zm7 4v6l5-3z'],
        ['il_s4', 'যেকোনো সময় ফিরে আসুন', 'il_s4d', 'একই নম্বরে লগইন করুন; "আমার কোর্স"-এ সব এনরোলমেন্ট থাকে।', 'M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5'],
      ] as $i => [$t, $tl, $d, $dl, $icon])
        <li class="relative rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200">
          <div class="flex items-center justify-between">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-soft">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
            </span>
            <span class="font-display text-3xl font-extrabold text-mint-200" data-step-num="{{ $i + 1 }}">০{{ ['১','২','৩','৪'][$i] }}</span>
          </div>
          <h3 class="mt-4 font-display text-lg font-bold text-ink-900" data-i18n="{{ $t }}">{{ $tl }}</h3>
          <p class="mt-2 text-sm leading-relaxed text-ink-500" data-i18n="{{ $d }}">{{ $dl }}</p>
        </li>
      @endforeach
    </ol>

    {{-- Student Panel --}}
    <div class="mt-12 overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-mint-200">
      <div class="grid lg:grid-cols-12">
        <div class="bg-brand-900 p-7 text-white sm:p-9 lg:col-span-5">
          <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-lime-300" data-i18n="ip_kicker">স্টুডেন্ট প্যানেল</span>
          <h3 class="mt-4 font-display text-2xl font-extrabold sm:text-3xl" data-i18n="ip_title">মোবাইল নম্বরে লগইন করলেই যা পাবেন</h3>
          <p class="mt-3 text-sm leading-relaxed text-white/80" data-i18n="ip_sub">আপনার সব কোর্স, ভিডিও ক্লাস আর অগ্রগতি — এক জায়গায়।</p>
          @if ($isStudent)
            <a href="{{ route('student.dashboard') }}" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-bold text-white shadow-soft transition hover:bg-brand-400" data-i18n="ip_cta_in">আমার ড্যাশবোর্ড →</a>
          @else
            <button type="button" onclick="window.openStudentLogin && window.openStudentLogin()" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-bold text-white shadow-soft transition hover:bg-brand-400" data-i18n="ip_cta">স্টুডেন্ট লগইন / সাইন আপ →</button>
          @endif
        </div>
        <div class="grid gap-5 p-7 sm:grid-cols-2 sm:p-9 lg:col-span-7">
          @foreach ([
            ['ip_f1', 'ড্যাশবোর্ড', 'ip_f1d', 'এনরোল করা কোর্স, মোট কোর্স ও যোগদানের তারিখ এক নজরে', 'M3 3h7v9H3zm11 0h7v5h-7zm0 9h7v9h-7zM3 16h7v5H3z'],
            ['ip_f2', 'সকল কোর্স', 'ip_f2d', '', 'M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zm20 0h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z'],
            ['ip_f3', 'আমার কোর্স', 'ip_f3d', 'এনরোল করা সব কোর্স এক জায়গায়, যেখান থেকে ছেড়েছিলেন সেখান থেকে শুরু করুন', 'M22 10 12 5 2 10l10 5 10-5zM6 12v5c3 2 9 2 12 0v-5'],
            ['ip_f4', 'ভিডিও ক্লাস', 'ip_f4d', 'ক্রম অনুযায়ী YouTube লেসন, আগের ও পরের বাটনসহ', 'M3 5h18v14H3zm7 4v6l5-3z'],
          ] as [$t, $tl, $d, $dl, $icon])
            <div class="flex gap-4">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-mint-100 text-brand-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
              </span>
              <div>
                <h4 class="font-display text-base font-bold text-ink-900" data-i18n="{{ $t }}">{{ $tl }}</h4>
                @if ($dl)
                  <p class="mt-1 text-sm text-ink-500" data-i18n="{{ $d }}">{{ $dl }}</p>
                @else
                  {{-- Course count from the database. --}}
                  <p class="mt-1 text-sm text-ink-500" data-stat-text="allCourses"></p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
