/*
 * Generates an importable Elementor PAGE template (.json) from the AFEX Hub
 * index.html landing page, using NATIVE Elementor widgets
 * (heading / text-editor / button / image) in the classic section→column→widget
 * model (most reliable format for hand-generated imports).
 *
 * Import via: Elementor → Templates → Saved Templates → Import Templates,
 * then "Insert" onto a page. (Header nav + footer are emitted but are better
 * rebuilt as global Header/Footer templates — see notes printed at the end.)
 */
const fs = require('fs');

// ---- id generator (Elementor uses 7-8 char hex-ish ids) ----
let _n = 0;
const id = () => (Date.now().toString(16).slice(-4) + (_n++).toString(16).padStart(4, '0')).slice(-8);

const FONT = "Plus Jakarta Sans";

// ---- helpers ----
const px = (size, unit = 'px') => ({ unit, size, sizes: [] });
const pad = (t, r, b, l) => ({ unit: 'px', top: '' + t, right: '' + r, bottom: '' + b, left: '' + l, isLinked: false });
const radius = (v) => ({ unit: 'px', top: '' + v, right: '' + v, bottom: '' + v, left: '' + v, isLinked: true });

function typo(prefix, { size, weight, lh, ls, family = FONT } = {}) {
  const s = {};
  s[`${prefix}_typography`] = 'custom';
  s[`${prefix}_font_family`] = family;
  if (size != null) s[`${prefix}_font_size`] = px(size);
  if (weight != null) s[`${prefix}_font_weight`] = '' + weight;
  if (lh != null) s[`${prefix}_line_height`] = px(lh, 'em');
  if (ls != null) s[`${prefix}_letter_spacing`] = px(ls);
  return s;
}

function widget(widgetType, settings) {
  return { id: id(), elType: 'widget', settings, elements: [], widgetType };
}
function column(settings, elements) {
  return { id: id(), elType: 'column', settings: { _column_size: settings._column_size ?? 100, _inline_size: settings._inline_size ?? null, ...settings }, elements, isInner: false };
}
function section(settings, elements, isInner = false) {
  return { id: id(), elType: 'section', settings, elements, isInner };
}

// ---- widget builders ----
const heading = (title, { tag = 'h2', color = '#0C1024', align = 'left', size, weight = 800, lh, ls, mb } = {}) =>
  widget('heading', {
    title, header_size: tag, align, title_color: color,
    ...typo('typography', { size, weight, lh, ls }),
    ...(mb != null ? { _margin: pad(0, 0, mb, 0) } : {}),
  });

const text = (html, { color = '#565B73', align = 'left', size = 17, weight = 400, lh = 1.6, maxw, mb } = {}) =>
  widget('text-editor', {
    editor: `<p>${html}</p>`, text_color: color, align,
    ...typo('typography', { size, weight, lh }),
    ...(maxw ? { _element_custom_width: px(maxw) } : {}),
    ...(mb != null ? { _margin: pad(0, 0, mb, 0) } : {}),
  });

const button = (txt, url, { bg = '#C7FE11', color = '#0C1024', align = 'left', radius: r = 44, size = 16, weight = 700 } = {}) =>
  widget('button', {
    text: txt, link: { url, is_external: '', nofollow: '' }, align,
    background_color: bg, button_text_color: color,
    border_radius: radius(r), text_padding: pad(16, 30, 16, 30),
    ...typo('typography', { size, weight }),
  });

const eyebrow = (txt, color = '#0000A8', align = 'left') =>
  heading(txt, { tag: 'div', color, align, size: 13, weight: 700, ls: 2, mb: 14 });

const stat = (num, label, { numColor = '#fff', labelColor = '#B7BBE0', numSize = 52, topBorder = false } = {}) =>
  column({ _column_size: 25, _inline_size: 25, ...(topBorder ? { border_border: 'solid', border_width: { unit: 'px', top: '2', right: '0', bottom: '0', left: '0', isLinked: false }, border_color: 'rgba(199,254,17,.6)', padding: pad(18, 0, 0, 0) } : {}) }, [
    heading(num, { tag: 'div', color: numColor, size: numSize, weight: 800, ls: -2, lh: 1, mb: 10 }),
    text(label, { color: labelColor, size: 15, weight: 500, lh: 1.4 }),
  ]);

// =========================================================================
// BUILD PAGE
// =========================================================================
const content = [];

// ---------- HERO ----------
content.push(section({
  layout: 'full_width', content_width: 'full', height: 'min-height', custom_height: px(88, 'vh'),
  background_background: 'classic',
  background_image: { url: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Fat_African-American_Student_In_Library_original_371366-2048x1365.jpg', id: '' },
  background_position: 'center center', background_size: 'cover',
  background_overlay_background: 'gradient',
  background_overlay_color: 'rgba(3,5,40,0.93)', background_overlay_color_b: 'rgba(3,5,40,0.12)',
  background_overlay_gradient_angle: px(90, 'deg'),
  padding: pad(104, 32, 56, 32),
}, [
  column({ _column_size: 100, _inline_size: null }, [
    heading('Where Big Dreams Meet Trusted Guidance', { tag: 'div', color: '#C7FE11', size: 23, weight: 500, mb: 20 }),
    heading('Your Trusted Gateway to World Class Education', { tag: 'h1', color: '#fff', size: 70, weight: 800, lh: 1.0, ls: -2.4, mb: 22 }),
    text('From choosing the right path to securing world-class opportunities, we support students and families every step of the way.', { color: '#D7DAF0', size: 20, lh: 1.6, mb: 34 }),
    button('Book a Consultation →', 'consultation.html', { align: 'left' }),
    section({ layout: 'full_width', content_width: 'full', _margin: pad(54, 0, 0, 0), gap: 'wide', structure: '30' }, [
      stat('$32M+', 'In scholarships secured', { numSize: 38 }),
      stat('300+', 'Ivy &amp; elite admissions', { numSize: 38 }),
      stat('95%', 'Programme success rate', { numSize: 38 }),
    ], true),
  ]),
]));

// ---------- UNIVERSITY LOGOS (static row; marquee needs custom CSS) ----------
const unis = ['Harvard', 'Princeton', 'Yale', 'Columbia', 'Stanford', 'Cornell', 'NYU', 'U. of Toronto', 'McGill', 'Georgetown', 'Bryn Mawr', 'Bucknell'];
content.push(section({
  layout: 'boxed', content_width: px(1240), background_background: 'classic', background_color: '#ffffff',
  border_border: 'solid', border_width: { unit: 'px', top: '1', right: '0', bottom: '1', left: '0', isLinked: false }, border_color: '#ECEEF6',
  padding: pad(42, 32, 40, 32),
}, [
  column({ _column_size: 100, _inline_size: null }, [
    heading('WHERE OUR STUDENTS EARN THEIR PLACES', { tag: 'div', color: '#9BA0B8', align: 'center', size: 12, weight: 700, ls: 2.5, mb: 30 }),
    text(unis.join('&nbsp;&nbsp;•&nbsp;&nbsp;'), { color: '#9BA0B8', align: 'center', size: 18, weight: 800 }),
  ]),
]));

// ---------- PROOF / OUTCOMES BAND ----------
content.push(section({
  layout: 'boxed', content_width: px(1240), background_background: 'classic', background_color: '#05084F',
  padding: pad(74, 32, 74, 32),
}, [
  column({ _column_size: 100, _inline_size: null }, [
    eyebrow("THE NUMBERS DON'T LIE", '#C7FE11'),
    heading("East Africa's most trusted admissions firm.", { tag: 'h2', color: '#fff', size: 44, weight: 800, lh: 1.05, ls: -1.2, mb: 18 }),
    text('Seven years guiding students through the most competitive admissions cycles in history — with financial aid built into every application from day one.', { color: '#B7BBE0', size: 17, mb: 42 }),
    section({ layout: 'full_width', content_width: 'full', gap: 'wide', structure: '40' }, [
      stat('$32M+', 'In scholarships secured', { topBorder: true }),
      stat('300+', 'Ivy &amp; elite admissions', { topBorder: true }),
      stat('95%', 'Programme success rate', { topBorder: true }),
      stat('300+', 'Students since 2018', { topBorder: true }),
    ], true),
  ]),
]));

// ---------- THREE SERVICES ----------
const services = [
  { n: '01', kicker: 'SAT TEST PREP', title: 'SAT Performance Program', desc: 'Diagnostic-driven coaching that turns a starting score into an offer-winning one.', feats: ['Full diagnostic assessment', 'Instructor-led Math + R/W', 'Timed practice-test suite', 'Test-day performance coaching'], cta: 'Explore SAT Prep →', href: 'students.html#sat', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Guy_In_Library_original_377530-scaled.jpg' },
  { n: '02', kicker: 'UNIVERSITY APPLICATION', title: 'University Admissions Strategy', desc: 'A tailored roadmap and relentless advocacy — from your first draft to your final offer.', feats: ['School selection for 12 institutions', 'Essay development &amp; coaching', 'Interview preparation', 'Scholarship &amp; aid strategy'], cta: 'Explore Admissions →', href: 'students.html#admissions', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/African-American_Student_In_Library_original_552888-scaled.jpg' },
  { n: '03', kicker: 'EDUCATION CONSULTANCY', title: 'Strategic Education Consultation', desc: 'A 60–90 minute expert session that maps the path from where you are to where you want to be.', feats: ['Academic profile review', 'Target-school assessment', 'SAT strategy &amp; timeline', 'Personalised action plan'], cta: 'Book a Consultation →', href: 'consultation.html', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Smart_African_Student_Posing_At._original_602026-scaled.jpg' },
];

const svcChildren = [
  column({ _column_size: 100, _inline_size: null }, [
    eyebrow('WHAT WE DO', '#0000A8', 'center'),
    heading('Three services. One path in.', { tag: 'h2', align: 'center', size: 48, weight: 800, lh: 1.04, ls: -1.5, mb: 18 }),
    text('Every student moves through one connected system — from a first score to a final offer.', { align: 'center', size: 19, color: '#565B73' }),
  ]),
];
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#ffffff', background_background: 'classic', padding: pad(90, 32, 30, 32) }, svcChildren));

services.forEach((s) => {
  content.push(section({
    layout: 'boxed', content_width: px(1240),
    background_background: 'classic', background_image: { url: s.img, id: '' }, background_size: 'cover', background_position: 'center center',
    background_overlay_background: 'classic', background_overlay_color: 'rgba(5,8,79,0.92)',
    border_radius: radius(28), padding: pad(34, 34, 34, 34), margin: pad(0, 0, 34, 0), gap: 'wide',
  }, [
    column({ _column_size: 50, _inline_size: 50, background_background: 'classic', background_image: { url: s.img, id: '' }, background_size: 'cover', background_position: 'center center', border_radius: radius(20), min_height: px(280) }, [
      heading(s.n, { tag: 'div', color: '#0000A8', size: 18, weight: 800 }),
    ]),
    column({ _column_size: 50, _inline_size: 50 }, [
      heading(s.kicker, { tag: 'div', color: '#C7FE11', size: 13, weight: 700, ls: 1.6, mb: 10 }),
      heading(s.title, { tag: 'h3', color: '#fff', size: 34, weight: 800, lh: 1.05, ls: -1, mb: 14 }),
      text(s.desc, { color: '#C8CBEA', size: 18, mb: 22 }),
      widget('icon-list', {
        view: 'traditional',
        icon_list: s.feats.map((f) => ({ text: f, selected_icon: { value: 'fas fa-check', library: 'fa-solid' }, _id: id() })),
        icon_color: '#C7FE11', text_color: '#E3E6F5',
        ...typo('icon_typography', { size: 15.5, weight: 500 }),
        space_between: px(11), _margin: pad(0, 0, 28, 0),
      }),
      button(s.cta, s.href, { align: 'left', size: 15 }),
    ]),
  ]));
});

// ---------- HOW IT WORKS ----------
const steps = [
  { k: 'STEP 01', t: 'Book a Consultation', d: 'Meet a senior consultant who reviews your profile and maps an honest plan.' },
  { k: 'STEP 02', t: 'Profile &amp; Strategy', d: 'A deep audit becomes your school list, positioning, and application timeline.' },
  { k: 'STEP 03', t: 'Application &amp; Essays', d: 'We refine every essay and short answer until each word earns its place.' },
  { k: 'STEP 04', t: 'Offers, Aid &amp; Enrolment', d: 'Compare aid packages, appeal waitlists, and decide with full clarity.' },
];
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#F4F6FF', background_background: 'classic', padding: pad(84, 32, 84, 32) }, [
  column({ _column_size: 100, _inline_size: null }, [
    eyebrow('THE PROCESS', '#0000A8'),
    heading('From where you are to where you want to be.', { tag: 'h2', size: 44, weight: 800, lh: 1.05, ls: -1.2, mb: 44 }),
    section({ layout: 'full_width', content_width: 'full', gap: 'extended', structure: '40' },
      steps.map((st) => column({ _column_size: 25, _inline_size: 25, background_background: 'classic', background_color: '#ffffff', border_border: 'solid', border_width: { unit: 'px', top: '1', right: '1', bottom: '1', left: '1', isLinked: true }, border_color: '#ECEEF6', border_radius: radius(20), padding: pad(26, 24, 26, 24) }, [
        heading(st.k, { tag: 'div', color: '#0000A8', size: 15, weight: 800, mb: 18 }),
        heading(st.t, { tag: 'div', color: '#0C1024', size: 20, weight: 700, ls: -0.4, mb: 10 }),
        text(st.d, { color: '#565B73', size: 15, lh: 1.55 }),
      ])), true),
  ]),
]));

// ---------- STUDENT STORIES ----------
const stories = [
  { badge: 'Accepted to Princeton', tag: '1320 → 1500 SAT', quote: '“AFEX prepped me with lessons and materials that gave me the concepts to ace the test. I came on the brink of giving up — and left with a 1500.”', name: 'Whitney Njogu', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/African-American_Student_In_Library_original_552888-scaled.jpg' },
  { badge: 'Accepted to Bucknell', tag: 'Full application support', quote: '“I didn’t know much about applying to the US or Canada. AFEX guided me through school selection and essays until I secured my place.”', name: 'Jackeline Masetu', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Guy_In_Library_original_377530-scaled.jpg' },
  { badge: 'Accepted to Bryn Mawr', tag: 'Early-deadline strategy', quote: '“The milestones and early deadlines they set meant I never rushed — which greatly contributed to my acceptance.”', name: 'Purity Wanjiku', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Smart_African_Student_Posing_At._original_602026-scaled.jpg' },
];
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#ffffff', background_background: 'classic', padding: pad(88, 32, 88, 32) }, [
  column({ _column_size: 100, _inline_size: null }, [
    eyebrow('STUDENT OUTCOMES', '#0000A8', 'center'),
    heading('They got in. You can too.', { tag: 'h2', align: 'center', size: 48, weight: 800, lh: 1.04, ls: -1.5, mb: 48 }),
    section({ layout: 'full_width', content_width: 'full', gap: 'extended', structure: '30' },
      stories.map((st) => column({ _column_size: 33, _inline_size: 33.333, border_border: 'solid', border_width: { unit: 'px', top: '1', right: '1', bottom: '1', left: '1', isLinked: true }, border_color: '#ECEEF6', border_radius: radius(24) }, [
        section({ layout: 'full_width', content_width: 'full', background_background: 'classic', background_image: { url: st.img, id: '' }, background_size: 'cover', background_position: 'center center', min_height: px(190), padding: pad(16, 16, 16, 16) }, [
          column({ _column_size: 100, _inline_size: null }, [heading(st.badge, { tag: 'div', color: '#fff', size: 12, weight: 700 })]),
        ], true),
        section({ layout: 'full_width', content_width: 'full', padding: pad(24, 24, 24, 24) }, [
          column({ _column_size: 100, _inline_size: null }, [
            heading(st.tag, { tag: 'div', color: '#0000A8', size: 12, weight: 700, mb: 16 }),
            text(st.quote, { color: '#2B2F45', size: 16, weight: 500, lh: 1.55, mb: 20 }),
            heading(st.name, { tag: 'div', color: '#0C1024', size: 16, weight: 800 }),
          ]),
        ], true),
      ])), true),
  ]),
]));

// ---------- NEWS ----------
const news = [
  { date: 'February 10, 2026', title: 'Choosing the Right University: Why “Best-Fit” Matters More Than “Best-Ranked”', href: 'article.html?a=best-fit', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/Fat_African-American_Student_In_Library_original_371366-2048x1365.jpg' },
  { date: 'February 10, 2026', title: 'When Should You Start Preparing for University Applications?', href: 'article.html?a=when-to-start', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/511.jpg' },
  { date: 'February 9, 2026', title: 'University Applications Are No Longer About Grades Alone', href: 'article.html?a=beyond-grades', img: 'https://www.afexhub.co.ke/backup2026/wp-content/uploads/2026/05/511.jpg' },
];
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#F4F6FF', background_background: 'classic', padding: pad(80, 32, 80, 32) }, [
  column({ _column_size: 100, _inline_size: null }, [
    heading('News &amp; articles', { tag: 'h2', size: 40, weight: 800, ls: -1.2, mb: 40 }),
    section({ layout: 'full_width', content_width: 'full', gap: 'extended', structure: '30' },
      news.map((a) => column({ _column_size: 33, _inline_size: 33.333, background_background: 'classic', background_color: '#ffffff', border_border: 'solid', border_width: { unit: 'px', top: '1', right: '1', bottom: '1', left: '1', isLinked: true }, border_color: '#ECEEF6', border_radius: radius(20) }, [
        section({ layout: 'full_width', content_width: 'full', background_background: 'classic', background_image: { url: a.img, id: '' }, background_size: 'cover', background_position: 'center center', min_height: px(180) }, [column({ _column_size: 100, _inline_size: null }, [])], true),
        section({ layout: 'full_width', content_width: 'full', padding: pad(22, 22, 22, 22) }, [
          column({ _column_size: 100, _inline_size: null }, [
            heading(a.date, { tag: 'div', color: '#9BA0B8', size: 13, weight: 600, mb: 10 }),
            heading(a.title, { tag: 'div', color: '#0C1024', size: 18, weight: 700, lh: 1.3, ls: -0.3, mb: 14 }),
            button('Read article →', a.href, { bg: 'transparent', color: '#0000A8', size: 14, align: 'left' }),
          ]),
        ], true),
      ])), true),
  ]),
]));

// ---------- FINAL CTA ----------
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#ffffff', background_background: 'classic', padding: pad(30, 32, 90, 32) }, [
  column({ _column_size: 100, _inline_size: null, background_background: 'classic', background_color: '#0000A8', border_radius: radius(32), padding: pad(74, 60, 74, 60) }, [
    heading('Ready to build your admissions strategy?', { tag: 'h2', align: 'center', color: '#fff', size: 46, weight: 800, lh: 1.05, ls: -1.4, mb: 16 }),
    text('Book a strategic consultation and let us map the path from where you are to where you want to be.', { align: 'center', color: '#C8CBEA', size: 18, mb: 32 }),
    button('Book a Consultation', 'consultation.html', { align: 'center', size: 17, weight: 800 }),
  ]),
]));

// ---------- FOOTER ----------
content.push(section({ layout: 'boxed', content_width: px(1240), background_color: '#05084F', background_background: 'classic', padding: pad(72, 32, 40, 32), gap: 'wide' }, [
  column({ _column_size: 40, _inline_size: 38 }, [
    heading('AFEX Hub', { tag: 'div', color: '#fff', size: 21, weight: 800, mb: 18 }),
    text("Kenya's premier university admissions &amp; SAT strategy firm — guiding East African students to world-class universities since 2018.", { color: '#B7BBE0', size: 15, mb: 20, lh: 1.6 }),
    text('+254 704 904 500<br>info.kenya@afexhub.co.ke<br>Nairobi, Kenya', { color: '#E3E6F5', size: 14, lh: 1.9 }),
  ]),
  column({ _column_size: 20, _inline_size: 20.6 }, [
    heading('STUDENTS', { tag: 'div', color: '#C7FE11', size: 13, weight: 700, ls: 1.5, mb: 18 }),
    text('Overview<br>Admissions Strategy<br>SAT Programme<br>Consultation<br>Results', { color: '#B7BBE0', size: 15, lh: 2.2 }),
  ]),
  column({ _column_size: 20, _inline_size: 20.6 }, [
    heading('PARENTS', { tag: 'div', color: '#C7FE11', size: 13, weight: 700, ls: 1.5, mb: 18 }),
    text('Overview<br>How It Works<br>Pricing<br>Results<br>FAQs', { color: '#B7BBE0', size: 15, lh: 2.2 }),
  ]),
  column({ _column_size: 20, _inline_size: 20.6 }, [
    heading('ABOUT &amp; APPLY', { tag: 'div', color: '#C7FE11', size: 13, weight: 700, ls: 1.5, mb: 18 }),
    text('Our Mission<br>Our Method<br>Why AFEX Hub<br>University Application<br>Contact', { color: '#B7BBE0', size: 15, lh: 2.2 }),
  ]),
]));

// =========================================================================
const out = {
  content,
  page_settings: { hide_title: 'yes', template: 'elementor_canvas', background_background: 'classic', background_color: '#ffffff' },
  version: '0.4',
  title: 'AFEX Hub — Home',
  type: 'page',
};

const outPath = process.argv[2] || 'elementor/afex-home.json';
fs.mkdirSync(require('path').dirname(outPath), { recursive: true });
fs.writeFileSync(outPath, JSON.stringify(out, null, 2));
console.log('Wrote ' + outPath);
console.log('Top-level sections: ' + content.length);
