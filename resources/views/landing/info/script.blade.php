{{-- Fills the info sections (info/glance, tracks, learn, career) from window.landingStats
     (set in <head> by routes/web.php from App\Services\LandingStats) and adds their EN/BN text
     to the landing page's own translations, so its language switcher covers them too. --}}
<script>
(() => {
  if (typeof translations === 'undefined' || typeof applyLang !== 'function') return;
  const S = window.landingStats || {};

  Object.assign(translations.bn, {
    nav_how: 'কীভাবে শিখবেন',
    ig_kicker: 'এক নজরে B2M', ig_t1: 'শূন্য থেকে শিখুন, সহজ বাংলায় —', ig_t2: 'প্রথম ক্লাস থেকে ক্যারিয়ার পর্যন্ত',
    ig_sub: 'ভাষা ও ক্যারিয়ার স্কিলের জন্য বাংলা-প্রথম লার্নিং প্ল্যাটফর্ম',
    ig_offer_t: 'আমরা যা দিচ্ছি', ig_offer_d: 'জাপানি, কোরিয়ান, আরবি ও ইংরেজির পাশাপাশি কম্পিউটার, ডিজিটাল, ক্যারিয়ার ও স্টাডি স্কিলের ফ্রি কোর্স — YouTube-এ ভিডিও ক্লাসসহ।',
    ig_goal_t: 'আমাদের লক্ষ্য', ig_goal_d: 'বাংলাদেশি শিক্ষার্থীদের দেশে ও বিদেশে পড়াশোনা ও কাজের জন্য একদম শূন্য থেকে প্রস্তুত করা।',
    ig_s1: 'নিবন্ধিত শিক্ষার্থী', ig_s2: 'কোর্স এনরোলমেন্ট', ig_s3: 'কোর্স সম্পন্ন',
    ig_cps_pre: 'প্রতি শিক্ষার্থী গড়ে', ig_cps_post: 'টি কোর্সে এনরোল করেছে',

    it_kicker: 'কোর্স অনুযায়ী এনরোলমেন্ট', it_title: 'ভাষা ট্র্যাক ও স্কিল ট্র্যাক', it_sub: 'টি ফ্রি কোর্স, সবই বাংলায়',
    it_lang: 'ভাষা ট্র্যাক', it_skill: 'স্কিল ট্র্যাক', it_total: 'ট্র্যাকের মোট এনরোলমেন্ট',
    it_leg_video: 'ভিডিও সিরিজ আছে', it_leg_soon: 'ভিডিও শীঘ্রই আসছে',
    it_cps: 'প্রতি শিক্ষার্থী গড়ে কোর্স: বেশিরভাগ শিক্ষার্থী একাধিক কোর্সে যুক্ত',

    il_kicker: 'কীভাবে শিখবেন', il_title: 'মাত্র ৪ ধাপে শুরু করুন', il_sub: 'ল্যান্ডিং পেজ থেকে ভিডিও প্লেয়ার পর্যন্ত — খুব সহজে',
    il_s1: 'ফোন OTP দিয়ে সাইন আপ', il_s1d: 'ল্যান্ডিং পেজে নাম ও মোবাইল নম্বর দিন, এক-বারের SMS কোড দিয়ে নিশ্চিত করুন।',
    il_s2: 'কোর্সে এনরোল করুন', il_s2d: 'স্টুডেন্ট পোর্টালে এক ক্লিকেই এনরোল। এখন সব কোর্সই ফ্রি।',
    il_s3: 'ভিডিও ক্লাস দেখুন', il_s3d: 'বিল্ট-ইন প্লেয়ারে পুরো লেসন তালিকা, আগের ও পরের ভিডিও বাটনসহ।',
    il_s4: 'যেকোনো সময় ফিরে আসুন', il_s4d: 'একই নম্বরে লগইন করুন; "আমার কোর্স"-এ সব এনরোলমেন্ট থাকে।',
    ip_kicker: 'স্টুডেন্ট প্যানেল', ip_title: 'মোবাইল নম্বরে লগইন করলেই যা পাবেন', ip_sub: 'আপনার সব কোর্স, ভিডিও ক্লাস আর অগ্রগতি — এক জায়গায়।',
    ip_cta: 'স্টুডেন্ট লগইন / সাইন আপ →', ip_cta_in: 'আমার ড্যাশবোর্ড →',
    ip_f1: 'ড্যাশবোর্ড', ip_f1d: 'এনরোল করা কোর্স, মোট কোর্স ও যোগদানের তারিখ এক নজরে',
    ip_f2: 'সকল কোর্স', ip_f3: 'আমার কোর্স', ip_f3d: 'এনরোল করা সব কোর্স এক জায়গায়, যেখান থেকে ছেড়েছিলেন সেখান থেকে শুরু করুন',
    ip_f4: 'ভিডিও ক্লাস', ip_f4d: 'ক্রম অনুযায়ী YouTube লেসন, আগের ও পরের বাটনসহ',

    ic_kicker: 'ক্যারিয়ার ইমপ্যাক্ট', ic_title: 'কোর্স থেকে চাকরি', ic_sub: 'B2M শিক্ষার্থীরা কীভাবে কোর্সের সাথে চাকরিকে যুক্ত করছে',
    ic_total: 'মোট শিক্ষার্থী', ic_total_d: 'জন শিক্ষার্থীর B2M কোর্স সম্পন্ন ও চাকরি — দুটোরই রেকর্ড আছে',
    ic_p1: 'আগে শেখা, তারপর কাজ', ic_p2: 'আগে কাজ, তারপর শেখা', ic_done: 'কোর্স সম্পন্ন', ic_job: 'চাকরি', ic_learners: 'জন শিক্ষার্থী',

    im_kicker: 'অনলাইন ট্রেনিং ইমপ্যাক্ট', im_title: 'নিবন্ধন থেকে কোর্স সম্পন্ন — আমাদের শিক্ষার্থীদের যাত্রা',
    im_sub: 'প্ল্যাটফর্ম ড্যাশবোর্ডের তথ্য অনুযায়ী, কতজন যুক্ত হয়েছেন, শিখতে শুরু করেছেন এবং কোর্স শেষ করেছেন।',
    im_hero_k: 'মূল প্রমাণ', im_hero: 'জন ইউনিক শিক্ষার্থী কোর্সে এনরোল করেছেন',
    im_reg: 'নিবন্ধন', im_enr: 'ইউনিক এনরোলমেন্ট', im_cmp: 'ইউনিক কোর্স সম্পন্ন',
    im_reg_enr: 'নিবন্ধন থেকে এনরোলমেন্ট', im_enr_cmp: 'এনরোলমেন্ট থেকে সম্পন্ন', im_male: 'পুরুষ', im_female: 'নারী',
    im_r1: 'নিবন্ধিতদের মধ্যে কোর্সে এনরোল করেছেন', im_r2: 'এনরোল করা শিক্ষার্থীদের মধ্যে কোর্স শেষ করেছেন', im_r3: 'মোট নিবন্ধিতদের মধ্যে কোর্স শেষ করেছেন',
    im_source: 'তথ্যসূত্র: অনলাইন ট্রেনিং ড্যাশবোর্ড (EARN Project), রিপোর্টিং সময়কাল ১ মে ২০২৫ – ১৯ ডিসেম্বর ২০২৬',
  });

  Object.assign(translations.en, {
    nav_how: 'How It Works',
    ig_kicker: 'Academy at a Glance', ig_t1: 'Learn from zero, in simple Bangla —', ig_t2: 'from first lesson to career ready',
    ig_sub: 'A Bangla-first learning platform for languages and career skills',
    ig_offer_t: 'What we offer', ig_offer_d: 'Free courses in Japanese, Korean, Arabic and English, plus computer, digital, career and study skills — with video lessons on YouTube.',
    ig_goal_t: 'Our goal', ig_goal_d: 'Help Bangladeshi learners prepare for study and work at home and abroad, starting from zero.',
    ig_s1: 'Registered Students', ig_s2: 'Course Enrollments', ig_s3: 'Course Completions',
    ig_cps_pre: 'On average, each student is enrolled in', ig_cps_post: 'courses',

    it_kicker: 'Enrollment by Course', it_title: 'Language Track & Skills Track', it_sub: ' free courses, all taught in Bangla',
    it_lang: 'Language Track', it_skill: 'Skills Track', it_total: 'Track total',
    it_leg_video: 'With video series', it_leg_soon: 'Videos coming soon',
    it_cps: 'courses per student: most learners join more than one course',

    il_kicker: 'How Students Learn', il_title: 'Get started in four steps', il_sub: 'From the landing page to the video player',
    il_s1: 'Sign up with phone OTP', il_s1d: 'Name and mobile number on the landing page, confirmed with a one-time SMS code.',
    il_s2: 'Enroll in a course', il_s2d: 'One click in the student portal. Every course is currently free.',
    il_s3: 'Watch video lessons', il_s3d: 'Built-in player with the full lesson list and next or previous buttons.',
    il_s4: 'Come back any time', il_s4d: 'Log in with the same number; My Courses keeps every enrollment.',
    ip_kicker: 'Student Panel', ip_title: 'What you get after signing in with your phone number', ip_sub: 'All your courses, video lessons and progress — in one place.',
    ip_cta: 'Student Login / Sign Up →', ip_cta_in: 'My Dashboard →',
    ip_f1: 'Dashboard', ip_f1d: 'Enrolled courses, total courses and join date at a glance',
    ip_f2: 'All courses', ip_f3: 'My Courses', ip_f3d: 'Every enrolled course in one place, ready to continue',
    ip_f4: 'Video classes', ip_f4d: 'YouTube lessons in order, with next and previous buttons',

    ic_kicker: 'Career Impact', ic_title: 'From course to career', ic_sub: 'How B2M learners connect a course with a job',
    ic_total: 'Total learners', ic_total_d: 'learners have both a B2M course completion and a job placement on record',
    ic_p1: 'Learn first, then work', ic_p2: 'Work first, then learn', ic_done: 'Course completion', ic_job: 'Job placement', ic_learners: 'learners',

    im_kicker: 'Online Training Impact', im_title: 'From sign-up to certificate — our learners\' journey',
    im_sub: 'Straight from the platform dashboard: how many joined, started learning and finished a course.',
    im_hero_k: 'Primary evidence', im_hero: 'unique learners enrolled in a course',
    im_reg: 'Registrations', im_enr: 'Unique Enrollments', im_cmp: 'Unique Completions',
    im_reg_enr: 'Registration to enrollment', im_enr_cmp: 'Enrollment to completion', im_male: 'Male', im_female: 'Female',
    im_r1: 'of registered users enrolled in a course', im_r2: 'of enrolled learners completed a course', im_r3: 'of all registered users completed a course',
    im_source: 'Source: online training dashboard (EARN Project), reporting period 1 May 2025 – 19 December 2026',
  });

  // Short English course names (the Bangla names come from the database).
  const enNames = {
    japanese: 'Japanese Course', korean: 'Korean Course', arabic: 'Arabic Course', english: 'Spoken English & Grammar',
    computer: 'Computer & Office Skills', digital: 'Digital & Freelancing Skills', career: 'Career, CV & Interview', study: 'Study Hacks & Exam Prep',
  };
  const courseName = (c, bn) => (bn ? c.title : (enNames[c.slug] || c.title));

  const courses = S.courses || [];
  const career = S.career || { total: 0, learnFirst: 0, workFirst: 0 };
  const top = courses.reduce((a, c) => (!a || c.enrollments > a.enrollments ? c : a), null);
  const soon = courses.filter(c => !c.videos);
  const soonAvg = soon.length ? Math.round(soon.reduce((s, c) => s + c.enrollments, 0) / soon.length) : 0;
  const maxEnroll = Math.max(1, ...courses.map(c => c.enrollments));
  const pct = (n) => (career.total ? Math.round((n / career.total) * 100) : 0);

  const values = {
    students: S.students || 0, enrollments: S.enrollments || 0, completions: S.completions || 0,
    coursesPerStudent: S.coursesPerStudent || 0, courseCount: courses.length,
    topCount: top ? top.enrollments : 0, soonAvg,
    careerTotal: career.total, learnFirst: career.learnFirst, workFirst: career.workFirst,
  };

  function renderInfoSections() {
    const bn = currentLang === 'bn';
    const num = (n) => { const s = Number(n).toLocaleString('en-US'); return bn ? toBnDigits(s) : s; };

    document.querySelectorAll('[data-stat]').forEach(el => { el.textContent = num(values[el.dataset.stat] ?? 0); });
    // Fixed figures (info/impact): the English text is kept in data-num.
    document.querySelectorAll('[data-num]').forEach(el => { el.textContent = bn ? toBnDigits(el.dataset.num) : el.dataset.num; });
    document.querySelectorAll('[data-step-num]').forEach(el => { const s = '0' + el.dataset.stepNum; el.textContent = bn ? toBnDigits(s) : s; });

    // Track cards: one row per course, bar width relative to the most-enrolled course.
    ['language', 'skill'].forEach(track => {
      const list = courses.filter(c => c.category === track);
      const rows = document.querySelector(`[data-track-rows="${track}"]`);
      if (rows) rows.innerHTML = list.map(c => `
        <li>
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-semibold text-ink-900">${courseName(c, bn)}</span>
            <span class="font-display font-bold text-ink-700">${num(c.enrollments)}</span>
          </div>
          <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full ${c.videos ? 'bg-brand-500' : 'bg-amber-400'}" style="width:${(c.enrollments / maxEnroll * 100).toFixed(1)}%"></div>
          </div>
        </li>`).join('');
      const total = document.querySelector(`[data-track-total="${track}"]`);
      if (total) total.textContent = num(list.reduce((s, c) => s + c.enrollments, 0));
    });

    const texts = {
      top: top ? (bn ? `${courseName(top, true)}-এ সবচেয়ে বেশি এনরোলমেন্ট` : `${courseName(top, false)} enrollments, the highest`) : '',
      soon: bn ? `ভিডিওর অপেক্ষায় থাকা ${toBnDigits(soon.length)}টি কোর্সের গড় এনরোলমেন্ট` : `average enrollments for the ${soon.length} courses still waiting for videos`,
      allCourses: bn ? `${toBnDigits(courses.length)}টি ফ্রি কোর্স দেখুন, এক ক্লিকে এনরোল করুন` : `Browse all ${courses.length} free courses and enroll in one click`,
      learnFirstPct: bn ? `মোটের ${toBnDigits(pct(career.learnFirst))}%` : `${pct(career.learnFirst)}% of total`,
      workFirstPct: bn ? `মোটের ${toBnDigits(pct(career.workFirst))}%` : `${pct(career.workFirst)}% of total`,
      careerSummary: bn
        ? `${toBnDigits(pct(career.learnFirst))}% আগে শিখেছে, ${toBnDigits(pct(career.workFirst))}% আগে থেকেই কাজ করছিল`
        : `${pct(career.learnFirst)}% studied first, ${pct(career.workFirst)}% were already working`,
    };
    document.querySelectorAll('[data-stat-text]').forEach(el => { el.textContent = texts[el.dataset.statText] || ''; });
    document.querySelectorAll('[data-bar]').forEach(el => { el.style.width = pct(values[el.dataset.bar]) + '%'; });
  }

  // Same name, so the language switcher (which calls applyLang) re-renders these sections too.
  const baseApplyLang = applyLang;
  applyLang = function (lang) { baseApplyLang(lang); renderInfoSections(); };
  applyLang(currentLang);
})();
</script>
