{{-- Student login (name + phone + OTP). Injected into the static landing page before </body>.
     Uses the landing page's Tailwind CDN setup, so the classes below match its design. --}}
@php($student = auth()->user())
@php($enrollCounts = \App\Models\Course::enrollCounts())
@php($landingVideos = \App\Models\Course::landingVideos())
<div id="studentAuthModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="saTitle">
  <div class="absolute inset-0 bg-ink-900/60 backdrop-blur-sm" data-sa-close></div>

  <div class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-card font-bangla">
    <button type="button" data-sa-close aria-label="বন্ধ করুন"
      class="absolute right-3 top-3 rounded-lg p-2 text-ink-500 transition hover:bg-mint-50 hover:text-ink-900">
      <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <div class="bg-gradient-to-br from-brand-700 to-brand-900 px-6 pb-6 pt-7 text-white">
      <img src="{{ asset('branding/logo.png') }}" alt="" class="mb-3 h-12 w-12 rounded-xl bg-white object-contain" />
      <h2 id="saTitle" class="font-display text-2xl font-extrabold">স্টুডেন্ট লগইন</h2>
      <p id="saSubtitle" class="mt-1 text-sm text-white/80">নাম ও মোবাইল নম্বর দিন, আমরা একটি OTP পাঠাব।</p>
    </div>

    {{-- Step 1: name + phone --}}
    <form id="saStepPhone" class="space-y-4 px-6 py-6" novalidate>
      <div>
        <label for="saName" class="mb-1.5 block text-sm font-semibold text-ink-900">আপনার নাম</label>
        <input id="saName" name="name" type="text" autocomplete="name" maxlength="100" required
          class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-ink-900 placeholder-ink-300 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
          placeholder="যেমন: রহিম উদ্দিন" />
        <p class="mt-1 hidden text-sm text-red-600" data-sa-error="name"></p>
      </div>
      <div>
        <label for="saPhone" class="mb-1.5 block text-sm font-semibold text-ink-900">মোবাইল নম্বর</label>
        <div class="flex rounded-lg border border-slate-300 transition focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20">
          <span class="flex items-center border-r border-slate-300 px-3 text-sm font-semibold text-ink-500">+88</span>
          <input id="saPhone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" required
            class="w-full rounded-r-lg px-3.5 py-3 text-ink-900 placeholder-ink-300 focus:outline-none"
            placeholder="01XXXXXXXXX" />
        </div>
        <p class="mt-1 hidden text-sm text-red-600" data-sa-error="phone"></p>
      </div>
      <button type="submit"
        class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-3 font-bold text-white shadow-soft transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-60">
        OTP পাঠান
      </button>
    </form>

    {{-- Step 2: OTP --}}
    <form id="saStepOtp" class="hidden space-y-4 px-6 py-6" novalidate>
      <p class="text-sm text-ink-700"><span id="saSentTo"></span>
        <button type="button" id="saChangePhone" class="font-semibold text-brand-700 hover:underline">নম্বর পরিবর্তন</button>
      </p>
      <p id="saDevOtp" class="hidden rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800 ring-1 ring-amber-200"></p>
      <div>
        <label for="saOtp" class="mb-1.5 block text-sm font-semibold text-ink-900">OTP কোড</label>
        <input id="saOtp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required
          class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-center font-sans text-2xl font-bold tracking-[0.5em] text-ink-900 placeholder-ink-300 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
          placeholder="••••••" />
        <p class="mt-1 hidden text-sm text-red-600" data-sa-error="otp"></p>
      </div>
      <button type="submit"
        class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-3 font-bold text-white shadow-soft transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-60">
        যাচাই করুন ও লগইন
      </button>
      <p class="text-center text-sm text-ink-500">
        কোড পাননি? <button type="button" id="saResend" class="font-semibold text-brand-700 hover:underline disabled:cursor-not-allowed disabled:text-ink-300 disabled:no-underline">আবার পাঠান</button>
      </p>
    </form>
  </div>
</div>

<script>
(() => {
  const loggedIn = @json((bool) $student?->hasRole('students'));
  const portalUrl = @json(route('student.dashboard'));
  const urls = { send: @json(route('student.otp.send')), verify: @json(route('student.otp.verify')) };
  const csrf = @json(csrf_token());

  const modal = document.getElementById('studentAuthModal');
  const stepPhone = document.getElementById('saStepPhone');
  const stepOtp = document.getElementById('saStepOtp');
  const nameEl = document.getElementById('saName');
  const phoneEl = document.getElementById('saPhone');
  const otpEl = document.getElementById('saOtp');
  const resendBtn = document.getElementById('saResend');
  const devOtp = document.getElementById('saDevOtp');
  let phone = '', timer = null;

  // --- Header buttons (desktop + mobile menu) ---
  const label = loggedIn ? 'আমার পোর্টাল' : 'স্টুডেন্ট লগইন';
  const icon = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0"/></svg>';
  function makeBtn(cls, labelCls = '') {
    const el = document.createElement(loggedIn ? 'a' : 'button');
    if (loggedIn) el.href = portalUrl; else { el.type = 'button'; el.addEventListener('click', open); }
    el.className = cls;
    el.setAttribute('aria-label', label);
    el.innerHTML = icon + '<span class="' + labelCls + '">' + label + '</span>';
    return el;
  }
  // Quick action bar under the nav: on phones only the icon shows (label is in the mobile menu too).
  const cta = document.querySelector('#quickActions a[data-i18n="nav_cta"]');
  if (cta) cta.before(makeBtn('inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-brand-500 bg-white px-3 py-2 text-sm font-bold text-brand-700 shadow-sm transition hover:bg-mint-50', 'hidden sm:inline'));
  const mobileCta = document.querySelector('#mobileMenu a[data-i18n="nav_cta"]');
  if (mobileCta) mobileCta.before(makeBtn('inline-flex justify-center items-center gap-1.5 rounded-lg border border-brand-500 px-4 py-2.5 text-sm font-bold text-brand-700'));

  // --- Modal ---
  function open() {
    modal.classList.remove('hidden'); modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    (stepOtp.classList.contains('hidden') ? nameEl : otpEl).focus();
  }
  function close() {
    modal.classList.add('hidden'); modal.classList.remove('flex');
    document.body.style.overflow = '';
  }
  modal.querySelectorAll('[data-sa-close]').forEach(el => el.addEventListener('click', close));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) close(); });
  window.openStudentLogin = open;

  function showStep(otp) {
    stepPhone.classList.toggle('hidden', otp);
    stepOtp.classList.toggle('hidden', !otp);
    document.getElementById('saSubtitle').textContent = otp
      ? 'মোবাইলে পাঠানো ৬ সংখ্যার কোডটি লিখুন।'
      : 'নাম ও মোবাইল নম্বর দিন, আমরা একটি OTP পাঠাব।';
  }
  function clearErrors() {
    modal.querySelectorAll('[data-sa-error]').forEach(el => { el.textContent = ''; el.classList.add('hidden'); });
  }
  function showErrors(errors) {
    Object.entries(errors || {}).forEach(([field, msgs]) => {
      const el = modal.querySelector(`[data-sa-error="${field}"]`)
        || modal.querySelector(stepOtp.classList.contains('hidden') ? '[data-sa-error="phone"]' : '[data-sa-error="otp"]');
      el.textContent = msgs[0]; el.classList.remove('hidden');
    });
  }
  async function post(url, body) {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      credentials: 'same-origin',
      body: JSON.stringify(body),
    });
    const data = await res.json().catch(() => ({}));
    if (res.status === 419) return { ok: false, data: { errors: { phone: ['সেশন শেষ হয়েছে, পেজটি রিফ্রেশ করুন।'] } } };
    if (res.status === 429) return { ok: false, data: { errors: { phone: ['অনেকবার চেষ্টা করেছেন, এক মিনিট পরে আবার চেষ্টা করুন।'] } } };
    return { ok: res.ok, data };
  }
  function busy(form, on) { form.querySelector('button[type=submit]').disabled = on; }

  function startCooldown(seconds) {
    clearInterval(timer);
    let left = seconds;
    resendBtn.disabled = true;
    const tick = () => {
      resendBtn.textContent = left > 0 ? `আবার পাঠান (${left}s)` : 'আবার পাঠান';
      if (left-- <= 0) { clearInterval(timer); resendBtn.disabled = false; }
    };
    tick(); timer = setInterval(tick, 1000);
  }

  async function sendOtp() {
    clearErrors();
    const { ok, data } = await post(urls.send, { name: nameEl.value.trim(), phone: phoneEl.value.trim() });
    if (!ok) { showErrors(data.errors || { phone: [data.message || 'কিছু একটা সমস্যা হয়েছে।'] }); return false; }
    phone = data.phone;
    document.getElementById('saSentTo').textContent = data.message + ' ';
    devOtp.classList.toggle('hidden', !data.dev_otp);
    devOtp.textContent = data.dev_otp ? `ডেভেলপমেন্ট মোড (SMS বন্ধ): আপনার OTP ${data.dev_otp}` : '';
    showStep(true);
    otpEl.value = ''; otpEl.focus();
    startCooldown(data.resend_in || 60);
    return true;
  }

  stepPhone.addEventListener('submit', async e => {
    e.preventDefault(); busy(stepPhone, true);
    try { await sendOtp(); } finally { busy(stepPhone, false); }
  });
  resendBtn.addEventListener('click', async () => {
    resendBtn.disabled = true;
    if (!(await sendOtp())) resendBtn.disabled = false;
  });
  document.getElementById('saChangePhone').addEventListener('click', () => { clearErrors(); showStep(false); phoneEl.focus(); });
  otpEl.addEventListener('input', () => {
    otpEl.value = otpEl.value.replace(/\D/g, '').slice(0, 6);
    if (otpEl.value.length === 6) stepOtp.requestSubmit();
  });
  stepOtp.addEventListener('submit', async e => {
    e.preventDefault(); clearErrors(); busy(stepOtp, true);
    try {
      const { ok, data } = await post(urls.verify, { phone, otp: otpEl.value });
      if (!ok) { showErrors(data.errors || { otp: [data.message || 'কিছু একটা সমস্যা হয়েছে।'] }); return; }
      window.location.href = data.redirect;
    } finally { busy(stepOtp, false); }
  });

  // --- Course videos: replace the landing page's hardcoded YouTube lists with the ones managed
  //     in the admin panel (Admin → কোর্স → ভিডিও). Must run before the count badges below. ---
  const landingVideos = @json($landingVideos);
  if (typeof courseCatalog !== 'undefined') {
    Object.entries(landingVideos).forEach(([slug, d]) => {
      const c = courseCatalog[slug];
      if (!c) return; // a course added in admin has no card on this static page
      c.videos = d.videos;
      if (d.playlistId) c.playlistId = d.playlistId; else delete c.playlistId;
    });
    if (typeof videoCourseKeys !== 'undefined') {
      videoCourseKeys.length = 0;
      Object.keys(courseCatalog).forEach(k => { if ((courseCatalog[k].videos || []).length) videoCourseKeys.push(k); });
    }
    document.querySelectorAll('.course-card').forEach((card, i) => {
      const key = ((card.getAttribute('onclick') || '').match(/openCourseModal\('([^']+)'\)/) || [])[1];
      const n = (courseCatalog[key] && courseCatalog[key].videos || []).length;
      const thumb = card.querySelector('.aspect-\\[16\\/10\\]');
      // "▶ 4 Videos" chip on the card thumbnail
      let chip = Array.from(card.querySelectorAll('span')).find(s => /^▶\s*\d+\s*Videos?$/i.test(s.textContent.trim()));
      if (n && !chip && thumb) {
        chip = document.createElement('span');
        chip.className = 'mt-3 self-start rounded-full bg-red-600 px-2.5 py-0.5 text-[11px] font-semibold text-white';
        thumb.appendChild(chip);
      }
      if (chip) { if (n) chip.textContent = `▶ ${n} Video${n > 1 ? 's' : ''}`; else chip.remove(); }
      // "Videos coming soon" chip
      const b = typeof studentBadges !== 'undefined' && studentBadges[i];
      if (b) {
        if (n && b.soonEl) { b.soonEl.remove(); b.soonEl = null; }
        if (!n && !b.soonEl && thumb) {
          b.soonEl = document.createElement('span');
          b.soonEl.className = 'absolute right-3 top-3 z-[2] rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-orange-600 shadow-sm ring-1 ring-orange-200';
          thumb.appendChild(b.soonEl);
        }
      }
    });
    if (typeof renderVideoClasses === 'function') renderVideoClasses();
  }

  // --- Course cards: replace the landing page's fixed "students learning" numbers with
  //     the real number of enrolled students per course (from the database). ---
  const enrollCounts = @json($enrollCounts);
  if (typeof studentBadges !== 'undefined' && typeof renderStudentCounts === 'function') {
    document.querySelectorAll('.course-card').forEach((card, i) => {
      const key = (card.getAttribute('onclick') || '').match(/openCourseModal\('([^']+)'\)/);
      if (studentBadges[i]) studentBadges[i].count = (key && enrollCounts[key[1]]) || 0;
    });
    // Same function name, so the landing page's language switcher keeps calling it.
    renderStudentCounts = function () {
      const bn = currentLang === 'bn';
      studentBadges.forEach(b => {
        const n = b.count.toLocaleString('en-US');
        b.numEl.textContent = bn ? toBnDigits(n) : n;
        b.labelEl.textContent = bn ? 'জন শিক্ষার্থী এনরোল করেছে' : (b.count === 1 ? 'student enrolled' : 'students enrolled');
        if (b.soonEl) b.soonEl.textContent = bn ? '⏳ ভিডিও শীঘ্রই আসছে' : '⏳ Videos Coming Soon';
      });
    };
    renderStudentCounts();
  }

  // /?login=1 (e.g. sent here from a student page) opens the popup straight away.
  if (!loggedIn && new URLSearchParams(location.search).get('login') === '1') open();
})();
</script>
