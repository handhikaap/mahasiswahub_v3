<x-layouts title="Event & Agenda · MahasiswaHub">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ─────────────────────────────────────────────────────────────
   SEMUA CSS DISCOPED KE .ev-page — tidak menyentuh body/html
   sehingga x-layouts navbar & footer tetap aman
───────────────────────────────────────────────────────────── */
.ev-page {
    --bg:       #f9f9fb;
    --bg-2:     #f3f4f8;
    --bg-3:     #eceef4;
    --surface:  #ffffff;
    --border:   rgba(0,0,0,0.07);
    --border-2: rgba(0,0,0,0.11);
    --ink:      #09090b;
    --ink-2:    #18181b;
    --muted:    #71717a;
    --faint:    #a1a1aa;
    --blue:     #2563eb;
    --blue-d:   #1d4ed8;
    --blue-l:   #3b82f6;
    --cyan:     #06b6d4;
    --violet:   #7c3aed;
    --emerald:  #059669;
    --amber:    #d97706;
    --rose:     #e11d48;
    --hero-bg:  #07070a;
    --sh-xs: 0 1px 3px rgba(0,0,0,0.04);
    --sh-sm: 0 2px 8px rgba(0,0,0,0.06),0 1px 2px rgba(0,0,0,0.04);
    --sh-md: 0 4px 20px rgba(0,0,0,0.07),0 1px 4px rgba(0,0,0,0.04);
    --sh-lg: 0 8px 32px rgba(0,0,0,0.09),0 2px 6px rgba(0,0,0,0.04);
    --sh-xl: 0 20px 64px rgba(0,0,0,0.1),0 4px 12px rgba(0,0,0,0.05);
    --r-sm:  8px;  --r-md:  12px; --r-lg: 16px;
    --r-xl:  20px; --r-2xl: 24px; --r-3xl: 32px;
    --ease:   cubic-bezier(0.16,1,0.3,1);
    --ease-b: cubic-bezier(0.34,1.56,0.64,1);
    --t:  0.2s;
    --t2: 0.35s;
    font-family: 'Inter', -apple-system, system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
    background: var(--bg);
    overflow-x: hidden;
}
/* Keyframes */
@keyframes ev-fadeUp   { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
@keyframes ev-orbA     { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(40px,-30px) scale(1.07);} }
@keyframes ev-orbB     { 0%,100%{transform:translate(0,0);} 50%{transform:translate(-35px,25px);} }
@keyframes ev-scan     { 0%{top:-1%;} 100%{top:102%;} }
@keyframes ev-blink    { 0%,100%{opacity:1;} 50%{opacity:.25;} }
@keyframes ev-grad     { 0%,100%{background-position:0% 50%;} 50%{background-position:100% 50%;} }
@keyframes ev-pulse    { 0%,100%{transform:scale(1);opacity:.6;} 50%{transform:scale(1.5);opacity:0;} }
@keyframes ev-hotPulse { 0%,100%{box-shadow:0 2px 8px rgba(239,68,68,.4);} 50%{box-shadow:0 2px 18px rgba(239,68,68,.65);} }
/* Scroll reveal */
.ev-page .sr { opacity:0; transform:translateY(22px); transition:opacity .6s var(--ease), transform .6s var(--ease); }
.ev-page .sr.on { opacity:1; transform:none; }
.ev-page .d1 { transition-delay:.06s!important; }
.ev-page .d2 { transition-delay:.12s!important; }
.ev-page .d3 { transition-delay:.18s!important; }
.ev-page .d4 { transition-delay:.24s!important; }
/* ── Helpers ── */
.ev-page .ep-container { max-width:1200px; margin:0 auto; padding:0 24px; }
.ev-page .ep-wrap      { max-width:1200px; margin:0 auto; padding:0 24px 80px; }
@media(min-width:1024px){ .ev-page .ep-container, .ev-page .ep-wrap { padding-left:40px; padding-right:40px; } }
.ev-page .serif-italic { font-family:'Instrument Serif',Georgia,serif; font-style:italic; font-weight:400; }
.ev-page .grad-text {
    background: linear-gradient(135deg,var(--blue),var(--cyan));
    background-size: 200% auto;
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    animation: ev-grad 5s ease infinite;
}
.ev-page .eyebrow-dark {
    display:inline-flex; align-items:center; gap:7px;
    font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
    color:rgba(255,255,255,.5); padding:5px 13px; border-radius:99px;
    background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.1);
    margin-bottom:14px;
}
/* ── Buttons ── */
.ev-page .btn {
    display:inline-flex; align-items:center; gap:7px;
    font-size:13.5px; font-weight:600; padding:9px 18px;
    border-radius:var(--r-md); border:none;
    transition:all var(--t2) var(--ease);
    white-space:nowrap; font-family:inherit; cursor:pointer;
    text-decoration:none;
}
.ev-page .btn-primary {
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff !important;
    box-shadow:0 1px 3px rgba(37,99,235,.2),0 4px 16px rgba(37,99,235,.2),inset 0 1px 0 rgba(255,255,255,.12);
}
.ev-page .btn-primary:hover { transform:translateY(-2px); box-shadow:0 2px 6px rgba(37,99,235,.25),0 8px 24px rgba(37,99,235,.3); }
.ev-page .btn-ghost  { background:transparent; color:var(--muted); border:1.5px solid var(--border-2); }
.ev-page .btn-ghost:hover  { background:var(--surface); color:var(--ink); }
.ev-page .btn-dark   { background:rgba(255,255,255,.07); color:rgba(255,255,255,.8) !important; border:1px solid rgba(255,255,255,.1); }
.ev-page .btn-dark:hover   { background:rgba(255,255,255,.13); }
.ev-page .btn-sm     { font-size:12.5px; padding:7px 14px; border-radius:var(--r-sm); }
/* ══════════════════════════════════════
   HERO
══════════════════════════════════════ */
.ev-page .ev-hero {
    background: var(--hero-bg);
    position:relative; overflow:hidden;
    padding: 64px 0 100px;
}
.ev-page .ev-hero-grid {
    position:absolute; inset:0; pointer-events:none;
    background-image:
        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
    background-size:52px 52px;
    -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black, transparent);
    mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black, transparent);
}
.ev-page .ev-orb {
    position:absolute; border-radius:50%; pointer-events:none; filter:blur(80px);
}
.ev-page .ev-orb-1 {
    width:600px; height:600px; top:-200px; left:-100px;
    background:radial-gradient(circle, rgba(37,99,235,.2), transparent 65%);
    animation: ev-orbA 22s ease-in-out infinite;
}
.ev-page .ev-orb-2 {
    width:450px; height:450px; top:-80px; right:-80px;
    background:radial-gradient(circle, rgba(6,182,212,.14), transparent 65%);
    animation: ev-orbB 28s ease-in-out infinite;
}
.ev-page .ev-orb-3 {
    width:350px; height:350px; bottom:-60px; left:40%;
    background:radial-gradient(circle, rgba(124,58,237,.1), transparent 65%);
    animation: ev-orbA 18s ease-in-out 4s infinite;
}
.ev-page .ev-scan {
    position:absolute; left:0; right:0; height:1px;
    background:linear-gradient(90deg, transparent, rgba(96,165,250,.5) 25%, rgba(34,211,238,.7) 50%, rgba(96,165,250,.5) 75%, transparent);
    animation: ev-scan 8s linear infinite;
    pointer-events:none; z-index:2;
}
.ev-page .ev-noise {
    position:absolute; inset:0; opacity:.016; pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:180px 180px;
}
.ev-page .ev-hero-fade {
    position:absolute; bottom:0; left:0; right:0; height:120px;
    background:linear-gradient(to bottom, transparent, var(--bg));
    z-index:5; pointer-events:none;
}
.ev-page .ev-hero-inner { position:relative; z-index:10; }
.ev-page .ev-badge {
    display:inline-flex; align-items:center; gap:9px;
    padding:7px 16px; border-radius:99px;
    background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);
    font-size:11px; font-weight:600; letter-spacing:.05em;
    color:rgba(255,255,255,.55); margin-bottom:24px;
}
.ev-page .ev-badge-dot {
    width:7px; height:7px; border-radius:50%;
    background:#22d3ee; box-shadow:0 0 8px rgba(34,211,238,.9);
    animation:ev-blink 2s ease-in-out infinite; position:relative;
}
.ev-page .ev-badge-dot::before {
    content:''; position:absolute; inset:-4px; border-radius:50%;
    border:1px solid rgba(34,211,238,.3); animation:ev-pulse 2s ease-out infinite;
}
.ev-page .ev-hero-title {
    font-size:clamp(2.4rem, 5.5vw, 4.2rem);
    font-weight:800; letter-spacing:-.046em; line-height:1.04;
    color:#fff; margin-bottom:18px;
}
.ev-page .ev-hero-lead {
    font-size:clamp(.9rem, 1.4vw, 1.05rem);
    color:rgba(255,255,255,.4); line-height:1.75;
    max-width:480px; margin-bottom:32px;
}
.ev-page .ev-hero-cta { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:52px; }
.ev-page .ev-stats {
    display:flex; background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.07); border-radius:var(--r-xl);
    overflow:hidden; width:fit-content;
}
.ev-page .ev-stat { padding:18px 28px; position:relative; }
.ev-page .ev-stat::after {
    content:''; position:absolute; top:20%; bottom:20%; right:0;
    width:1px; background:rgba(255,255,255,.07);
}
.ev-page .ev-stat:last-child::after { display:none; }
.ev-page .ev-stat-num { font-size:1.5rem; font-weight:900; color:#fff; letter-spacing:-.04em; line-height:1; }
.ev-page .ev-stat-label { font-size:10.5px; color:rgba(255,255,255,.32); font-weight:500; letter-spacing:.03em; margin-top:3px; }
/* ══════════════════════════════════════
   CATEGORY PILLS
══════════════════════════════════════ */
.ev-page .cat-strip { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:28px; }
.ev-page .cat-pill {
    display:inline-flex; align-items:center; gap:6px;
    padding:7px 16px; border-radius:99px;
    font-size:13px; font-weight:600;
    border:1.5px solid var(--border-2);
    background:var(--surface); color:var(--muted);
    transition:all var(--t2) var(--ease);
    text-decoration:none; white-space:nowrap;
    box-shadow:var(--sh-xs);
}
.ev-page .cat-pill:hover { border-color:rgba(37,99,235,.25); color:var(--blue); background:rgba(37,99,235,.04); transform:translateY(-1px); }
.ev-page .cat-pill.active { background:var(--blue); border-color:var(--blue); color:#fff !important; box-shadow:0 4px 12px rgba(37,99,235,.28); }
/* ══════════════════════════════════════
   FILTER SURFACE
══════════════════════════════════════ */
.ev-page .filter-surface {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl); padding:24px 28px;
    box-shadow:var(--sh-md); position:relative; overflow:hidden;
    margin-bottom:32px;
}
.ev-page .filter-surface::before {
    content:''; position:absolute; top:0; left:0; right:0; height:2px;
    background:linear-gradient(90deg, var(--blue), var(--cyan));
    background-size:200% auto; animation:ev-grad 4s linear infinite;
}
.ev-page .f-label { font-size:10.5px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); display:block; margin-bottom:6px; }
.ev-page .f-row { display:grid; grid-template-columns:1fr 200px auto; gap:12px; align-items:end; }
@media(max-width:768px){ .ev-page .f-row { grid-template-columns:1fr 1fr; } }
@media(max-width:520px){ .ev-page .f-row { grid-template-columns:1fr; } }
.ev-page .f-input {
    width:100%; background:var(--bg); border:1.5px solid var(--border-2);
    border-radius:var(--r-md); padding:10px 14px;
    font-size:13.5px; color:var(--ink); font-family:'Inter',inherit;
    transition:border-color var(--t), box-shadow var(--t), background var(--t);
    outline:none; appearance:none;
}
.ev-page .f-input:focus { border-color:var(--blue); background:var(--surface); box-shadow:0 0 0 3px rgba(37,99,235,.08); }
.ev-page .f-search-wrap { position:relative; }
.ev-page .f-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:var(--faint); pointer-events:none; }
.ev-page .f-search-wrap .f-input { padding-left:38px; }
.ev-page .f-btns { display:flex; gap:8px; }
.ev-page .active-chips { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:14px; padding-top:14px; border-top:1px solid var(--border); }
.ev-page .chip { display:inline-flex; align-items:center; gap:5px; background:rgba(37,99,235,.07); border:1px solid rgba(37,99,235,.15); color:var(--blue); font-size:12px; font-weight:700; padding:4px 11px; border-radius:99px; }
.ev-page .result-count { font-size:13px; color:var(--muted); }
.ev-page .result-count strong { color:var(--ink); }
/* ══════════════════════════════════════
   SECTION HEADER
══════════════════════════════════════ */
.ev-page .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
.ev-page .section-title { font-size:1.2rem; font-weight:800; letter-spacing:-.025em; display:flex; align-items:center; gap:9px; color:var(--ink); }
.ev-page .count-badge { background:var(--bg-3); color:var(--muted); font-size:11.5px; font-weight:700; padding:3px 11px; border-radius:99px; letter-spacing:0; }
/* ══════════════════════════════════════
   EVENT CARDS
══════════════════════════════════════ */
.ev-page .events-grid { display:grid; grid-template-columns:1fr; gap:20px; }
@media(min-width:640px)  { .ev-page .events-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .ev-page .events-grid { grid-template-columns:repeat(3,1fr); } }
.ev-page .ev-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); overflow:hidden;
    display:flex; flex-direction:column;
    box-shadow:var(--sh-xs);
    opacity:0; transform:translateY(14px) scale(.99);
    transition:opacity .5s var(--ease), transform .5s var(--ease), box-shadow var(--t2), border-color var(--t2), translate var(--t2) var(--ease);
    text-decoration:none;
}
.ev-page .ev-card.on { opacity:1; transform:none; }
.ev-page .ev-card:hover { translate:0 -5px; box-shadow:var(--sh-xl); border-color:rgba(37,99,235,.13); }
.ev-page .ev-img-wrap { position:relative; height:188px; overflow:hidden; background:var(--bg-2); flex-shrink:0; }
.ev-page .ev-img { width:100%; height:100%; object-fit:cover; transition:transform .6s var(--ease); }
.ev-page .ev-card:hover .ev-img { transform:scale(1.06); }
.ev-page .ev-placeholder { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px; transition:transform .5s var(--ease); }
.ev-page .ev-card:hover .ev-placeholder { transform:scale(1.03); }
.ev-page .ev-ph-icon { width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:1.6rem; background:rgba(255,255,255,.7); box-shadow:var(--sh-sm); }
.ev-page .tipe-seminar  .ev-placeholder { background:linear-gradient(135deg,#eff6ff,#dbeafe); }
.ev-page .tipe-webinar  .ev-placeholder { background:linear-gradient(135deg,#f0fdf4,#dcfce7); }
.ev-page .tipe-lomba    .ev-placeholder { background:linear-gradient(135deg,#fff7ed,#fed7aa); }
.ev-page .tipe-workshop .ev-placeholder { background:linear-gradient(135deg,#fdf4ff,#f3e8ff); }
.ev-page .tipe-pameran  .ev-placeholder { background:linear-gradient(135deg,#fefce8,#fef08a); }
.ev-page .tipe-lainnya  .ev-placeholder { background:linear-gradient(135deg,#f8fafc,#e2e8f0); }
.ev-page .badge-tipe {
    position:absolute; top:12px; left:12px; z-index:2;
    font-size:10.5px; font-weight:700; padding:4px 11px; border-radius:99px;
    background:rgba(255,255,255,.92); backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.6); box-shadow:var(--sh-xs); letter-spacing:.02em;
}
.ev-page .badge-hot {
    position:absolute; top:12px; right:12px; z-index:2;
    background:#ef4444; color:#fff; font-size:10px; font-weight:800;
    padding:4px 10px; border-radius:99px; letter-spacing:.03em;
    box-shadow:0 2px 8px rgba(239,68,68,.4);
    animation:ev-hotPulse 2.2s ease-in-out infinite;
}
.ev-page .ev-body { padding:18px 20px; display:flex; flex-direction:column; flex:1; }
.ev-page .ev-title {
    font-size:14.5px; font-weight:700; color:var(--ink); line-height:1.45;
    letter-spacing:-.018em; margin-bottom:7px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    transition:color var(--t);
}
.ev-page .ev-card:hover .ev-title { color:var(--blue); }
.ev-page .ev-desc {
    font-size:12.5px; color:var(--muted); line-height:1.65; margin-bottom:14px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
.ev-page .ev-metas { display:flex; flex-direction:column; gap:5px; flex:1; }
.ev-page .ev-meta { display:flex; align-items:center; gap:8px; font-size:12px; color:var(--muted); }
.ev-page .ev-meta-icon { width:20px; height:20px; border-radius:6px; background:rgba(37,99,235,.07); display:flex; align-items:center; justify-content:center; font-size:10px; flex-shrink:0; }
.ev-page .ev-footer { margin-top:14px; padding-top:14px; border-top:1px solid var(--border); }
.ev-page .ev-reg-btn {
    display:block; text-align:center;
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff !important; font-size:12.5px; font-weight:700;
    padding:9px 16px; border-radius:var(--r-md);
    box-shadow:0 4px 12px rgba(37,99,235,.25);
    transition:all var(--t2) var(--ease);
}
.ev-page .ev-reg-btn:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(37,99,235,.35); }
/* ══════════════════════════════════════
   PAST EVENTS
══════════════════════════════════════ */
.ev-page .past-grid { display:grid; grid-template-columns:1fr; gap:8px; }
@media(min-width:640px) { .ev-page .past-grid { grid-template-columns:repeat(2,1fr); } }
.ev-page .past-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-lg); padding:14px 16px;
    display:flex; align-items:center; gap:12px;
    text-decoration:none; opacity:.7;
    transition:opacity var(--t2), border-color var(--t2), box-shadow var(--t2), translate var(--t2) var(--ease);
    box-shadow:var(--sh-xs);
}
.ev-page .past-card:hover { opacity:1; border-color:rgba(37,99,235,.14); box-shadow:var(--sh-md); translate:0 -2px; }
.ev-page .past-thumb { width:48px; height:48px; border-radius:12px; overflow:hidden; flex-shrink:0; background:var(--bg-2); display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
.ev-page .past-thumb img { width:100%; height:100%; object-fit:cover; }
.ev-page .past-info { flex:1; min-width:0; }
.ev-page .past-title { font-size:13.5px; font-weight:700; color:var(--ink-2); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; letter-spacing:-.012em; }
.ev-page .past-sub { font-size:11.5px; color:var(--faint); margin-top:2px; }
.ev-page .past-status { font-size:10.5px; font-weight:700; padding:3px 10px; border-radius:99px; background:var(--bg-2); color:var(--faint); flex-shrink:0; letter-spacing:.03em; }
/* ══════════════════════════════════════
   EMPTY STATE
══════════════════════════════════════ */
.ev-page .empty-state {
    display:flex; flex-direction:column; align-items:center;
    padding:72px 24px; text-align:center;
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl);
}
.ev-page .empty-icon { width:72px; height:72px; border-radius:20px; background:var(--bg-2); border:1.5px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:2rem; margin-bottom:18px; }
.ev-page .empty-title { font-size:1.05rem; font-weight:800; letter-spacing:-.02em; margin-bottom:8px; color:var(--ink); }
.ev-page .empty-desc { font-size:13.5px; color:var(--muted); max-width:300px; line-height:1.7; margin-bottom:22px; }
/* ══════════════════════════════════════
   FAQ
══════════════════════════════════════ */
.ev-page .faq-list { display:flex; flex-direction:column; gap:8px; }
.ev-page .faq-item { background:var(--surface); border:1.5px solid var(--border); border-radius:var(--r-lg); overflow:hidden; transition:border-color var(--t2); }
.ev-page .faq-item:hover { border-color:rgba(37,99,235,.13); }
.ev-page .faq-q { width:100%; text-align:left; background:none; border:none; padding:16px 18px; display:flex; align-items:center; justify-content:space-between; gap:14px; font-size:14px; font-weight:700; color:var(--ink); letter-spacing:-.012em; cursor:pointer; font-family:'Inter',inherit; transition:color var(--t); }
.ev-page .faq-q:hover { color:var(--blue); }
.ev-page .faq-icon-wrap { width:22px; height:22px; border-radius:7px; background:var(--bg-2); display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:all var(--t2); color:var(--muted); }
.ev-page .faq-item.open .faq-icon-wrap { background:rgba(37,99,235,.1); color:var(--blue); transform:rotate(45deg); }
.ev-page .faq-a { display:none; padding:0 18px 16px; font-size:13.5px; color:var(--muted); line-height:1.75; }
.ev-page .faq-item.open .faq-a { display:block; }
/* ══════════════════════════════════════
   MINI CTA
══════════════════════════════════════ */
.ev-page .mini-cta {
    background:var(--hero-bg); border-radius:var(--r-3xl);
    padding:52px 48px; text-align:center;
    position:relative; overflow:hidden;
}
@media(max-width:640px){ .ev-page .mini-cta { padding:36px 20px; } }
.ev-page .mini-cta-orb { position:absolute; width:400px; height:400px; border-radius:50%; filter:blur(80px); pointer-events:none; }
/* ══════════════════════════════════════
   PAGINATION
══════════════════════════════════════ */
.ev-page .pagi nav { display:flex; justify-content:center; gap:4px; flex-wrap:wrap; margin-top:32px; }
.ev-page .pagi nav span,
.ev-page .pagi nav a {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:36px; height:36px; padding:0 10px; border-radius:var(--r-sm);
    font-size:13px; font-weight:600; border:1.5px solid var(--border-2);
    text-decoration:none; transition:all var(--t); color:var(--muted);
    background:var(--surface); box-shadow:var(--sh-xs);
}
.ev-page .pagi nav a:hover { border-color:rgba(37,99,235,.2); color:var(--blue); background:rgba(37,99,235,.04); transform:translateY(-1px); }
.ev-page .pagi [aria-current="page"]>span { background:var(--blue) !important; color:#fff !important; border-color:var(--blue) !important; box-shadow:0 4px 12px rgba(37,99,235,.3) !important; }
/* Divider */
.ev-page .ev-divider { height:1px; background:linear-gradient(90deg,transparent,var(--border-2),transparent); border:none; margin:48px 0; }
</style>
{{-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ --}}
<div class="ev-page">
<section class="ev-hero">
    <div class="ev-hero-grid"></div>
    <div class="ev-orb ev-orb-1"></div>
    <div class="ev-orb ev-orb-2"></div>
    <div class="ev-orb ev-orb-3"></div>
    <div class="ev-scan"></div>
    <div class="ev-noise"></div>
    <div class="ev-hero-fade"></div>
    <div class="ep-container ev-hero-inner">
        <div style="max-width:620px;">
            <div style="animation:ev-fadeUp .7s cubic-bezier(0.16,1,0.3,1) both;">
                <div class="ev-badge">
                    <div class="ev-badge-dot"></div>
                    Live Updates · Event Kampus
                </div>
            </div>
            <div style="animation:ev-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .08s both;">
                <h1 class="ev-hero-title">
                    Event &amp;<br>
                    <span class="serif-italic grad-text">Agenda</span>
                    <span style="color:rgba(255,255,255,.85);"> Kampus</span>
                </h1>
            </div>
            <div style="animation:ev-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .16s both;">
                <p class="ev-hero-lead">Seminar, webinar, lomba, dan workshop terbaik — semua dalam satu tempat. Jangan lewatkan kesempatanmu untuk berkembang.</p>
            </div>
            <div style="animation:ev-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .22s both;">
                <div class="ev-hero-cta">
                    <a href="#events" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Lihat Semua Event
                    </a>

                </div>
            </div>
            <div style="animation:ev-fadeUp .8s cubic-bezier(0.16,1,0.3,1) .3s both;">
                <div class="ev-stats">
                    <div class="ev-stat">
                        <div class="ev-stat-num">{{ $upcoming->total() }}</div>
                        <div class="ev-stat-label">Event Aktif</div>
                    </div>
                    <div class="ev-stat">
                        <div class="ev-stat-num">6</div>
                        <div class="ev-stat-label">Kategori</div>
                    </div>
                    <div class="ev-stat">
                        <div class="ev-stat-num">{{ $past->count() }}</div>
                        <div class="ev-stat-label">Event Lalu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- ════════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════ --}}
<div class="ep-wrap" id="events">
    {{-- Category pills --}}
    <div class="cat-strip sr" style="padding-top:8px;">
        <a href="/event" class="cat-pill {{ !request('tipe') ? 'active' : '' }}">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
            Semua
        </a>
        @foreach([
            ['Seminar','🎤'],['Webinar','💻'],['Lomba','🏆'],
            ['Workshop','🛠️'],['Pameran','🖼️'],['Lainnya','✨'],
        ] as [$tipe, $icon])
        <a href="/event?tipe={{ $tipe }}" class="cat-pill {{ request('tipe') === $tipe ? 'active' : '' }}">
            {{ $icon }} {{ $tipe }}
        </a>
        @endforeach
    </div>
    {{-- Filter --}}
    <div class="filter-surface sr d1">
        <form method="GET">
            <div class="f-row">
                <div>
                    <label class="f-label">Cari Event</label>
                    <div class="f-search-wrap">
                        <svg class="f-icon" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <input type="search" name="search" class="f-input" value="{{ request('search') }}" placeholder="Judul, penyelenggara, lokasi...">
                    </div>
                </div>
                <div>
                    <label class="f-label">Tipe Event</label>
                    <select name="tipe" class="f-input">
                        <option value="">Semua Tipe</option>
                        @foreach(['Seminar','Webinar','Lomba','Workshop','Pameran','Lainnya'] as $t)
                        <option value="{{ $t }}" @selected(request('tipe') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="f-btns" style="align-self:flex-end;">
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Cari
                    </button>
                    @if(request()->hasAny(['search','tipe']))
                    <a href="/event" class="btn btn-ghost">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </a>
                    @endif
                </div>
            </div>
            @if(request()->hasAny(['search','tipe']) || $upcoming->total() > 0)
            <div class="active-chips">
                @if(request('search'))<span class="chip">🔍 "{{ request('search') }}"</span>@endif
                @if(request('tipe'))<span class="chip">📂 {{ request('tipe') }}</span>@endif
                <span class="result-count">— <strong>{{ $upcoming->total() }}</strong> event mendatang</span>
            </div>
            @endif
        </form>
    </div>
    {{-- ── Upcoming Events ── --}}
    <div class="section-head sr d2">
        <div class="section-title">
            🔥 Event Mendatang
            <span class="count-badge">{{ $upcoming->total() }}</span>
        </div>
        @auth
        @endauth
    </div>
    @if($upcoming->count() === 0)
    <div class="empty-state sr d3">
        <div class="empty-icon">📭</div>
        <div class="empty-title">Tidak Ada Event</div>
        <p class="empty-desc">Belum ada event mendatang saat ini. Coba ubah filter atau periksa kembali nanti.</p>
        <a href="/event" class="btn btn-primary">Reset Filter</a>
    </div>
    @else
    <div class="events-grid">
        @foreach($upcoming as $i => $event)
      @php $tipeSlug = strtolower($event->tipe ?? 'lainnya'); $daysLeft = (int) now()->diffInDays($event->tanggal_mulai, false); @endphp
        <a href="/event/{{ $event->id }}" class="ev-card tipe-{{ $tipeSlug }}" data-idx="{{ $i }}">
            <div class="ev-img-wrap">
                @if($event->poster)
                    <img src="{{ asset($event->poster) }}" class="ev-img" alt="{{ $event->judul }}">
                @else
                    <div class="ev-placeholder">
                        <div class="ev-ph-icon">{{ $event->tipe_icon }}</div>
                        <span style="font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);">{{ $event->tipe }}</span>
                    </div>
                @endif
                <div class="badge-tipe">{{ $event->tipe_icon }} {{ $event->tipe }}</div>
                @if($daysLeft >= 0 && $daysLeft <= 7)
                <div class="badge-hot">{{ $daysLeft === 0 ? '🔴 Hari ini' : $daysLeft.' hari lagi' }}</div>
                @endif
            </div>
            <div class="ev-body">
                <h3 class="ev-title">{{ $event->judul }}</h3>
                <p class="ev-desc">{!! strip_tags(Str::limit($event->deskripsi, 90)) !!}</p>
                <div class="ev-metas">
                    <div class="ev-meta">
                        <div class="ev-meta-icon">📅</div>
                        <span>{{ $event->tanggal_mulai->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="ev-meta">
                        <div class="ev-meta-icon">🕐</div>
                        <span>{{ $event->tanggal_mulai->format('H:i') }} WIB</span>
                    </div>
                    @if($event->lokasi)
                    <div class="ev-meta">
                        <div class="ev-meta-icon">📍</div>
                        <span style="overflow:hidden;white-space:nowrap;text-overflow:ellipsis;">{{ $event->lokasi }}</span>
                    </div>
                    @endif
                    @if($event->penyelenggara)
                    <div class="ev-meta">
                        <div class="ev-meta-icon">🏛️</div>
                        <span style="overflow:hidden;white-space:nowrap;text-overflow:ellipsis;">{{ $event->penyelenggara }}</span>
                    </div>
                    @endif
                </div>
                @if($event->link_daftar)
                <div class="ev-footer">
                    <div class="ev-reg-btn">Daftar Sekarang →</div>
                </div>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    @endif
    @if($upcoming->hasPages())
    <div class="pagi">{{ $upcoming->links() }}</div>
    @endif
    {{-- ── Past Events ── --}}
    @if($past->count() > 0)
    <hr class="ev-divider">
    <div class="section-head sr">
        <div class="section-title" style="color:var(--muted);font-size:1.1rem;">
            ⏰ Event Lalu
            <span class="count-badge">{{ $past->count() }}</span>
        </div>
    </div>
    <div class="past-grid">
        @foreach($past as $i => $event)
        <a href="/event/{{ $event->id }}" class="past-card sr" style="transition-delay:{{ $i * 0.04 }}s;">
            <div class="past-thumb">
                @if($event->poster)<img src="{{ asset($event->poster) }}" alt="">
                @else {{ $event->tipe_icon }}
                @endif
            </div>
            <div class="past-info">
                <div class="past-title">{{ $event->judul }}</div>
                <div class="past-sub">{{ $event->tanggal_mulai->format('d M Y') }} · {{ $event->tipe }}</div>
            </div>
            <div class="past-status">Selesai</div>
        </a>
        @endforeach
    </div>
    @endif
    {{-- ── FAQ ── --}}
    <hr class="ev-divider">
    <div class="section-head sr">
        <div class="section-title">💬 Pertanyaan Umum</div>
    </div>
    <div class="faq-list sr d1">
        @foreach([
            ['Bagaimana cara mendaftar event?','Klik kartu event yang kamu minati, lalu klik tombol "Daftar Sekarang". Kamu akan diarahkan ke halaman pendaftaran resmi yang disediakan penyelenggara.'],
            ['Apakah semua event gratis?','Tidak semua — setiap event memiliki kebijakan biaya sendiri. Detail biaya pendaftaran tercantum di halaman detail masing-masing event.'],
            ['Apakah sertifikat diberikan otomatis?','Sertifikat biasanya diberikan setelah kamu menghadiri event dan mengisi presensi. Mekanisme detail ada di halaman event masing-masing.'],
            ['Bisakah saya mengusulkan event baru?','Tidak hanya admin yang bisa mengulkan event tertentu.'],
        ] as $idx => [$q, $a])
        <div class="faq-item" id="ev-faq-{{ $idx }}">
            <button class="faq-q" onclick="evToggleFaq('ev-faq-{{ $idx }}')">
                <span>{{ $q }}</span>
                <div class="faq-icon-wrap">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                </div>
            </button>
            <div class="faq-a">{{ $a }}</div>
        </div>
        @endforeach
    </div>
    {{-- ── Mini CTA ── --}}
    <hr class="ev-divider">
    <div class="mini-cta sr">
        <div class="mini-cta-orb" style="top:-120px;left:-80px;background:radial-gradient(circle,rgba(37,99,235,.22),transparent 65%);"></div>
        <div class="mini-cta-orb" style="bottom:-100px;right:-60px;background:radial-gradient(circle,rgba(124,58,237,.15),transparent 65%);"></div>
        <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);background-size:48px 48px;pointer-events:none;"></div>
        <div style="position:relative;z-index:2;">
            <div class="eyebrow-dark" style="margin-bottom:16px;">Jangan Ketinggalan</div>
            <h2 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:800;letter-spacing:-.04em;color:#fff;margin-bottom:12px;line-height:1.1;font-family:'Inter',sans-serif;">
                Selalu Update<br>
                <span class="serif-italic" style="background:linear-gradient(135deg,#60a5fa,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Event Favoritmu.</span>
            </h2>
            <p style="font-size:14px;color:rgba(255,255,255,.38);max-width:380px;margin:0 auto 28px;line-height:1.7;">Daftarkan dirimu dan dapatkan notifikasi setiap ada event baru yang sesuai minatmu.</p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <a href="/register" class="btn btn-primary">
                    Daftar Sekarang — Gratis
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="#events" class="btn btn-dark">Lihat Event →</a>
            </div>
        </div>
    </div>
</div>{{-- /ep-wrap --}}
</div>{{-- /ev-page --}}
<script>
(function(){
    'use strict';
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
        });
    }, { threshold:0.06, rootMargin:'0px 0px -24px 0px' });
    document.querySelectorAll('.ev-page .sr').forEach(el => io.observe(el));
    /* Event card stagger */
    const cards = document.querySelectorAll('.ev-page .ev-card');
    const cio = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const idx = parseInt(e.target.dataset.idx || 0);
                setTimeout(() => e.target.classList.add('on'), (idx % 3) * 55 + Math.floor(idx / 3) * 40);
                cio.unobserve(e.target);
            }
        });
    }, { threshold:0.04, rootMargin:'0px 0px -16px 0px' });
    cards.forEach(c => cio.observe(c));
    /* FAQ */
    window.evToggleFaq = function(id) {
        const item = document.getElementById(id);
        const wasOpen = item.classList.contains('open');
        document.querySelectorAll('.ev-page .faq-item.open').forEach(el => el.classList.remove('open'));
        if (!wasOpen) item.classList.add('open');
    };
    /* Smooth scroll */
    document.querySelectorAll('.ev-page a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const id = a.getAttribute('href').slice(1);
            const target = document.getElementById(id);
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior:'smooth', block:'start' }); }
        });
    });
})();
</script>
</x-layouts>