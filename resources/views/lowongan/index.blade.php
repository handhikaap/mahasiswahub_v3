<x-layouts title="Lowongan Magang & Kerja · MahasiswaHub">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ═══════════════════════════════════════════════════════════
   SEMUA CSS DISCOPED KE .lw-page — TIDAK MENYENTUH body/html
   Sehingga x-layouts navbar & footer tetap aman
═══════════════════════════════════════════════════════════ */
.lw-page {
    --bg:        #f9f9fb;
    --bg-2:      #f3f4f8;
    --bg-3:      #eceef4;
    --surface:   #ffffff;
    --border:    rgba(0,0,0,0.07);
    --border-2:  rgba(0,0,0,0.11);
    --ink:       #09090b;
    --ink-2:     #18181b;
    --muted:     #71717a;
    --faint:     #a1a1aa;
    --blue:      #2563eb;
    --blue-d:    #1d4ed8;
    --blue-l:    #3b82f6;
    --cyan:      #06b6d4;
    --violet:    #7c3aed;
    --emerald:   #059669;
    --amber:     #d97706;
    --rose:      #e11d48;
    --hero-bg:   #07070a;
    --sh-xs: 0 1px 3px rgba(0,0,0,0.04);
    --sh-sm: 0 2px 8px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --sh-md: 0 4px 20px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
    --sh-lg: 0 8px 32px rgba(0,0,0,0.09), 0 2px 6px rgba(0,0,0,0.04);
    --sh-xl: 0 20px 64px rgba(0,0,0,0.10), 0 4px 12px rgba(0,0,0,0.05);
    --r-sm:  8px;  --r-md:  12px;
    --r-lg:  16px; --r-xl:  20px;
    --r-2xl: 24px; --r-3xl: 32px;
    --ease:   cubic-bezier(0.16,1,0.3,1);
    --ease-b: cubic-bezier(0.34,1.56,0.64,1);
    --t:  0.2s; --t2: 0.35s;
    font-family: 'Inter', -apple-system, system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
    background: var(--bg);
}
/* ── Keyframes (prefixed lw-) ── */
@keyframes lw-fadeUp  { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:none;} }
@keyframes lw-orbA    { 0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(40px,-30px) scale(1.07);} }
@keyframes lw-orbB    { 0%,100%{transform:translate(0,0);}50%{transform:translate(-35px,25px);} }
@keyframes lw-scan    { 0%{top:-1%;}100%{top:102%;} }
@keyframes lw-blink   { 0%,100%{opacity:1;}50%{opacity:.25;} }
@keyframes lw-grad    { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes lw-pulse   { 0%,100%{transform:scale(1);opacity:.6;}50%{transform:scale(1.5);opacity:0;} }
@keyframes lw-ticker  { 0%{transform:translateX(0);}100%{transform:translateX(-50%);} }
@keyframes lw-topline { 0%,100%{box-shadow:0 2px 8px rgba(239,68,68,.4);}50%{box-shadow:0 2px 18px rgba(239,68,68,.65);} }
/* ── Scroll reveal ── */
.lw-page .sr  { opacity:0; transform:translateY(22px); transition:opacity .6s var(--ease), transform .6s var(--ease); }
.lw-page .sr.on { opacity:1; transform:none; }
.lw-page .d1  { transition-delay:.06s !important; }
.lw-page .d2  { transition-delay:.12s !important; }
.lw-page .d3  { transition-delay:.18s !important; }
.lw-page .d4  { transition-delay:.24s !important; }
/* ── Layout helpers ── */
.lw-page .lw-container { max-width:1200px; margin:0 auto; padding:0 24px; }
.lw-page .lw-wrap      { max-width:1200px; margin:0 auto; padding:0 24px 80px; }
@media(min-width:1024px){ .lw-page .lw-container,.lw-page .lw-wrap { padding-left:40px; padding-right:40px; } }
/* ── Text helpers ── */
.lw-page .serif   { font-family:'Instrument Serif',Georgia,serif; font-style:italic; font-weight:400; }
.lw-page .grad    {
    background:linear-gradient(135deg,var(--blue),var(--cyan));
    background-size:200% auto;
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    animation:lw-grad 5s ease infinite;
}
.lw-page .eyebrow-dark {
    display:inline-flex; align-items:center; gap:7px;
    font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
    color:rgba(255,255,255,.5); padding:5px 13px; border-radius:99px;
    background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.1);
}
/* ── Buttons ── */
.lw-page .btn {
    display:inline-flex; align-items:center; gap:7px;
    font-size:13.5px; font-weight:600; padding:9px 18px;
    border-radius:var(--r-md); border:none;
    transition:all var(--t2) var(--ease);
    white-space:nowrap; font-family:'Inter',inherit;
    cursor:pointer; text-decoration:none;
}
.lw-page .btn-primary {
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff !important;
    box-shadow:0 1px 3px rgba(37,99,235,.2),0 4px 16px rgba(37,99,235,.2),inset 0 1px 0 rgba(255,255,255,.12);
}
.lw-page .btn-primary:hover { transform:translateY(-2px); box-shadow:0 2px 6px rgba(37,99,235,.25),0 8px 24px rgba(37,99,235,.3); }
.lw-page .btn-ghost  { background:transparent; color:var(--muted); border:1.5px solid var(--border-2); }
.lw-page .btn-ghost:hover  { background:var(--surface); color:var(--ink); }
.lw-page .btn-dark   { background:rgba(255,255,255,.07); color:rgba(255,255,255,.8) !important; border:1px solid rgba(255,255,255,.1); }
.lw-page .btn-dark:hover   { background:rgba(255,255,255,.13); }
.lw-page .btn-sm     { font-size:12.5px; padding:7px 14px; border-radius:var(--r-sm); }
.lw-page .btn-white  { background:#fff; color:var(--blue) !important; box-shadow:0 4px 16px rgba(0,0,0,.18); }
.lw-page .btn-white:hover  { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,.22); }
/* ══════════════════════════════════════
   HERO
══════════════════════════════════════ */
.lw-page .lw-hero {
    background:var(--hero-bg);
    position:relative; overflow:hidden;
    padding:64px 0 100px;
}
.lw-page .lw-hero-grid {
    position:absolute; inset:0; pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
    background-size:52px 52px;
    -webkit-mask-image:radial-gradient(ellipse 80% 70% at 50% 40%,black,transparent);
    mask-image:radial-gradient(ellipse 80% 70% at 50% 40%,black,transparent);
}
.lw-page .lw-orb {
    position:absolute; border-radius:50%; pointer-events:none; filter:blur(80px);
}
.lw-page .lw-orb-1 { width:600px;height:600px;top:-200px;left:-100px;background:radial-gradient(circle,rgba(37,99,235,.2),transparent 65%);animation:lw-orbA 22s ease-in-out infinite; }
.lw-page .lw-orb-2 { width:450px;height:450px;top:-80px;right:-80px;background:radial-gradient(circle,rgba(6,182,212,.14),transparent 65%);animation:lw-orbB 28s ease-in-out infinite; }
.lw-page .lw-orb-3 { width:350px;height:350px;bottom:-60px;left:40%;background:radial-gradient(circle,rgba(124,58,237,.1),transparent 65%);animation:lw-orbA 18s ease-in-out 4s infinite; }
.lw-page .lw-scan {
    position:absolute; left:0; right:0; height:1px;
    background:linear-gradient(90deg,transparent,rgba(96,165,250,.5) 25%,rgba(34,211,238,.7) 50%,rgba(96,165,250,.5) 75%,transparent);
    animation:lw-scan 8s linear infinite; pointer-events:none; z-index:2;
}
.lw-page .lw-noise {
    position:absolute; inset:0; opacity:.016; pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:180px 180px;
}
.lw-page .lw-hero-fade {
    position:absolute; bottom:0; left:0; right:0; height:120px;
    background:linear-gradient(to bottom,transparent,var(--bg));
    z-index:5; pointer-events:none;
}
.lw-page .lw-hero-inner { position:relative; z-index:10; }
.lw-page .lw-badge {
    display:inline-flex; align-items:center; gap:9px;
    padding:7px 16px; border-radius:99px;
    background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1);
    font-size:11px; font-weight:600; letter-spacing:.05em;
    color:rgba(255,255,255,.55); margin-bottom:24px;
}
.lw-page .lw-badge-dot {
    width:7px; height:7px; border-radius:50%;
    background:#22d3ee; box-shadow:0 0 8px rgba(34,211,238,.9);
    animation:lw-blink 2s ease-in-out infinite; position:relative;
}
.lw-page .lw-badge-dot::before {
    content:''; position:absolute; inset:-4px; border-radius:50%;
    border:1px solid rgba(34,211,238,.3); animation:lw-pulse 2s ease-out infinite;
}
.lw-page .lw-hero-title {
    font-size:clamp(2.4rem,5.5vw,4.2rem);
    font-weight:800; letter-spacing:-.046em; line-height:1.04;
    color:#fff; margin-bottom:18px;
}
.lw-page .lw-hero-lead {
    font-size:clamp(.9rem,1.4vw,1.05rem);
    color:rgba(255,255,255,.4); line-height:1.75;
    max-width:480px; margin-bottom:32px;
}
.lw-page .lw-cta-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:52px; }
.lw-page .lw-stats {
    display:flex; background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.07); border-radius:var(--r-xl);
    overflow:hidden; width:fit-content;
}
.lw-page .lw-stat { padding:18px 28px; position:relative; }
.lw-page .lw-stat::after { content:''; position:absolute; top:20%; bottom:20%; right:0; width:1px; background:rgba(255,255,255,.07); }
.lw-page .lw-stat:last-child::after { display:none; }
.lw-page .lw-stat-num   { font-size:1.5rem; font-weight:900; color:#fff; letter-spacing:-.04em; line-height:1; }
.lw-page .lw-stat-label { font-size:10.5px; color:rgba(255,255,255,.32); font-weight:500; letter-spacing:.03em; margin-top:3px; }
/* ══════════════════════════════════════
   COMPANY TICKER
══════════════════════════════════════ */
.lw-page .ticker-wrap {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); padding:14px 20px;
    margin-bottom:24px; display:flex; align-items:center;
    gap:16px; overflow:hidden; box-shadow:var(--sh-xs);
}
.lw-page .ticker-label {
    font-size:10.5px; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
    color:var(--faint); white-space:nowrap; flex-shrink:0;
    padding-right:16px; border-right:1px solid var(--border-2);
}
.lw-page .ticker-track {
    display:flex; gap:28px; width:max-content;
    animation:lw-ticker 30s linear infinite;
}
.lw-page .ticker-track:hover { animation-play-state:paused; }
.lw-page .ticker-item {
    display:flex; align-items:center; gap:8px;
    font-size:13px; font-weight:600; color:var(--faint);
    white-space:nowrap; transition:color var(--t);
}
.lw-page .ticker-item:hover { color:var(--muted); }
.lw-page .ticker-icon {
    width:26px; height:26px; border-radius:8px;
    background:var(--bg-2); border:1px solid var(--border);
    display:flex; align-items:center; justify-content:center;
    font-size:13px;
}
/* ══════════════════════════════════════
   CATEGORY PILLS
══════════════════════════════════════ */
.lw-page .cat-strip { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:28px; }
.lw-page .cat-pill {
    display:inline-flex; align-items:center; gap:6px;
    padding:7px 16px; border-radius:99px;
    font-size:13px; font-weight:600;
    border:1.5px solid var(--border-2);
    background:var(--surface); color:var(--muted);
    transition:all var(--t2) var(--ease);
    text-decoration:none; white-space:nowrap;
    box-shadow:var(--sh-xs);
}
.lw-page .cat-pill:hover { border-color:rgba(37,99,235,.25); color:var(--blue); background:rgba(37,99,235,.04); transform:translateY(-1px); }
.lw-page .cat-pill.active { background:var(--blue); border-color:var(--blue); color:#fff !important; box-shadow:0 4px 12px rgba(37,99,235,.28); }
/* ══════════════════════════════════════
   FILTER SURFACE
══════════════════════════════════════ */
.lw-page .filter-surface {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl); padding:24px 28px;
    box-shadow:var(--sh-md); position:relative; overflow:hidden;
    margin-bottom:32px;
}
.lw-page .filter-surface::before {
    content:''; position:absolute; top:0; left:0; right:0; height:2px;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    background-size:200% auto; animation:lw-grad 4s linear infinite;
}
.lw-page .f-label { font-size:10.5px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); display:block; margin-bottom:6px; }
.lw-page .f-row   { display:grid; grid-template-columns:1fr 200px auto; gap:12px; align-items:end; }
@media(max-width:768px){ .lw-page .f-row { grid-template-columns:1fr 1fr; } }
@media(max-width:520px){ .lw-page .f-row { grid-template-columns:1fr; } }
.lw-page .f-input {
    width:100%; background:var(--bg); border:1.5px solid var(--border-2);
    border-radius:var(--r-md); padding:10px 14px;
    font-size:13.5px; color:var(--ink); font-family:'Inter',inherit;
    transition:border-color var(--t), box-shadow var(--t), background var(--t);
    outline:none; appearance:none;
}
.lw-page .f-input:focus { border-color:var(--blue); background:var(--surface); box-shadow:0 0 0 3px rgba(37,99,235,.08); }
.lw-page .f-input::placeholder { color:var(--faint); }
.lw-page .f-search-wrap { position:relative; }
.lw-page .f-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:var(--faint); pointer-events:none; }
.lw-page .f-search-wrap .f-input { padding-left:38px; }
.lw-page .f-btns { display:flex; gap:8px; }
.lw-page .active-chips { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:14px; padding-top:14px; border-top:1px solid var(--border); }
.lw-page .chip { display:inline-flex; align-items:center; gap:5px; background:rgba(37,99,235,.07); border:1px solid rgba(37,99,235,.15); color:var(--blue); font-size:12px; font-weight:700; padding:4px 11px; border-radius:99px; }
.lw-page .result-count { font-size:13px; color:var(--muted); }
.lw-page .result-count strong { color:var(--ink); }
/* ══════════════════════════════════════
   SECTION HEADER
══════════════════════════════════════ */
.lw-page .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
.lw-page .section-title { font-size:1.2rem; font-weight:800; letter-spacing:-.025em; display:flex; align-items:center; gap:9px; color:var(--ink); }
.lw-page .count-badge { background:var(--bg-3); color:var(--muted); font-size:11.5px; font-weight:700; padding:3px 11px; border-radius:99px; letter-spacing:0; }
/* ══════════════════════════════════════
   JOB CARDS
══════════════════════════════════════ */
.lw-page .job-grid { display:grid; grid-template-columns:1fr; gap:18px; }
@media(min-width:640px)  { .lw-page .job-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .lw-page .job-grid { grid-template-columns:repeat(3,1fr); } }
.lw-page .job-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); padding:22px;
    display:flex; flex-direction:column;
    box-shadow:var(--sh-xs); text-decoration:none;
    position:relative; overflow:hidden;
    opacity:0; transform:translateY(14px) scale(.99);
    transition:opacity .5s var(--ease), transform .5s var(--ease), box-shadow var(--t2), border-color var(--t2), translate var(--t2) var(--ease);
}
.lw-page .job-card.on { opacity:1; transform:none; }
.lw-page .job-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:2px;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    opacity:0; transition:opacity var(--t2);
}
.lw-page .job-card:hover { translate:0 -5px; box-shadow:var(--sh-xl); border-color:rgba(37,99,235,.14); }
.lw-page .job-card:hover::before { opacity:1; }
.lw-page .job-card-head { display:flex; align-items:flex-start; gap:14px; margin-bottom:14px; }
.lw-page .job-logo {
    width:50px; height:50px; border-radius:14px;
    background:var(--bg-2); border:1.5px solid var(--border);
    display:flex; align-items:center; justify-content:center;
    font-size:20px; flex-shrink:0; overflow:hidden;
    transition:box-shadow var(--t2);
}
.lw-page .job-card:hover .job-logo { box-shadow:var(--sh-sm); }
.lw-page .job-logo img { width:100%; height:100%; object-fit:cover; }
.lw-page .job-title-area { flex:1; min-width:0; }
.lw-page .job-title {
    font-size:14.5px; font-weight:700; color:var(--ink); line-height:1.35;
    letter-spacing:-.018em; margin-bottom:3px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    transition:color var(--t);
}
.lw-page .job-card:hover .job-title { color:var(--blue); }
.lw-page .job-company { font-size:13px; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.lw-page .job-badges { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px; }
.lw-page .job-badge {
    font-size:10.5px; font-weight:700; padding:4px 10px; border-radius:99px;
    border:1px solid; letter-spacing:.02em; display:inline-flex; align-items:center; gap:4px;
}
.lw-page .job-badge-loc {
    font-size:10.5px; font-weight:500; padding:4px 10px; border-radius:99px;
    background:var(--bg-2); color:var(--muted); border:1px solid var(--border-2);
    display:inline-flex; align-items:center; gap:4px;
}
.lw-page .job-desc {
    font-size:13px; color:var(--muted); line-height:1.65; flex:1;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    margin-bottom:14px;
}
.lw-page .job-card-foot {
    display:flex; align-items:center; justify-content:space-between;
    padding-top:12px; border-top:1px solid var(--border);
}
.lw-page .job-deadline { display:flex; align-items:center; gap:5px; font-size:12px; color:var(--faint); font-weight:500; }
.lw-page .job-deadline.urgent { color:#ef4444; }
.lw-page .job-deadline.open   { color:var(--emerald); }
.lw-page .job-cta { display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:700; color:var(--blue); transition:gap var(--t) var(--ease); }
.lw-page .job-card:hover .job-cta { gap:8px; }
/* Deadline urgent pill */
.lw-page .deadline-pill {
    font-size:10px; font-weight:700;
    background:#fff5f5; color:#ef4444;
    border:1px solid #fecaca; border-radius:99px;
    padding:1px 7px; margin-left:4px;
    animation:lw-topline 2.2s ease-in-out infinite;
}
/* ══════════════════════════════════════
   EMPTY STATE
══════════════════════════════════════ */
.lw-page .empty-state {
    display:flex; flex-direction:column; align-items:center;
    padding:72px 24px; text-align:center;
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl);
}
.lw-page .empty-icon  { width:72px;height:72px;border-radius:20px;background:var(--bg-2);border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:18px; }
.lw-page .empty-title { font-size:1.05rem;font-weight:800;letter-spacing:-.02em;margin-bottom:8px;color:var(--ink); }
.lw-page .empty-desc  { font-size:13.5px;color:var(--muted);max-width:300px;line-height:1.7;margin-bottom:22px; }
/* ══════════════════════════════════════
   TIPS SECTION (3 cards)
══════════════════════════════════════ */
.lw-page .tips-grid { display:grid; grid-template-columns:1fr; gap:14px; }
@media(min-width:640px)  { .lw-page .tips-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .lw-page .tips-grid { grid-template-columns:repeat(3,1fr); } }
.lw-page .tip-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); padding:22px;
    position:relative; overflow:hidden;
    transition:box-shadow var(--t2), translate var(--t2) var(--ease), border-color var(--t2);
}
.lw-page .tip-card::after {
    content:''; position:absolute; bottom:0; left:0; right:0; height:3px;
    border-radius:0 0 var(--r-xl) var(--r-xl); opacity:0; transition:opacity var(--t2);
}
.lw-page .tip-card:hover { translate:0 -3px; box-shadow:var(--sh-lg); border-color:rgba(37,99,235,.1); }
.lw-page .tip-card:hover::after { opacity:1; }
.lw-page .tip-blue::after  { background:linear-gradient(90deg,var(--blue),var(--cyan)); }
.lw-page .tip-green::after { background:linear-gradient(90deg,var(--emerald),#34d399); }
.lw-page .tip-amber::after { background:linear-gradient(90deg,var(--amber),#fcd34d); }
.lw-page .tip-icon { width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:14px; }
.lw-page .tip-icon-blue  { background:rgba(37,99,235,.08);  }
.lw-page .tip-icon-green { background:rgba(5,150,105,.08);   }
.lw-page .tip-icon-amber { background:rgba(217,119,6,.08);   }
.lw-page .tip-title { font-size:14px; font-weight:700; color:var(--ink-2); margin-bottom:8px; letter-spacing:-.01em; }
.lw-page .tip-body  { font-size:13px; color:var(--muted); line-height:1.7; }
/* ══════════════════════════════════════
   CTA BANNER (dark)
══════════════════════════════════════ */
.lw-page .lw-cta {
    background:var(--hero-bg); border-radius:var(--r-3xl);
    padding:52px 48px; display:flex;
    align-items:center; justify-content:space-between;
    gap:32px; flex-wrap:wrap;
    position:relative; overflow:hidden;
}
@media(max-width:640px){ .lw-page .lw-cta { padding:36px 24px; } }
.lw-page .lw-cta-orb { position:absolute; border-radius:50%; filter:blur(80px); pointer-events:none; }
.lw-page .lw-cta-title { font-size:clamp(1.5rem,3.5vw,2rem); font-weight:800; letter-spacing:-.04em; color:#fff; margin-bottom:10px; line-height:1.1; font-family:'Inter',sans-serif; }
.lw-page .lw-cta-sub   { font-size:14px; color:rgba(255,255,255,.4); max-width:380px; line-height:1.7; }
.lw-page .lw-cta-actions { display:flex; gap:10px; flex-shrink:0; flex-wrap:wrap; }
/* ══════════════════════════════════════
   FAQ
══════════════════════════════════════ */
.lw-page .faq-list { display:flex; flex-direction:column; gap:8px; }
.lw-page .faq-item { background:var(--surface); border:1.5px solid var(--border); border-radius:var(--r-lg); overflow:hidden; transition:border-color var(--t2); }
.lw-page .faq-item:hover { border-color:rgba(37,99,235,.13); }
.lw-page .faq-q { width:100%; text-align:left; background:none; border:none; padding:16px 18px; display:flex; align-items:center; justify-content:space-between; gap:14px; font-size:14px; font-weight:700; color:var(--ink); letter-spacing:-.012em; cursor:pointer; font-family:'Inter',inherit; transition:color var(--t); }
.lw-page .faq-q:hover { color:var(--blue); }
.lw-page .faq-icon-wrap { width:22px;height:22px;border-radius:7px;background:var(--bg-2);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all var(--t2);color:var(--muted); }
.lw-page .faq-item.open .faq-icon-wrap { background:rgba(37,99,235,.1); color:var(--blue); transform:rotate(45deg); }
.lw-page .faq-a { display:none; padding:0 18px 16px; font-size:13.5px; color:var(--muted); line-height:1.75; }
.lw-page .faq-item.open .faq-a { display:block; }
/* ══════════════════════════════════════
   PAGINATION
══════════════════════════════════════ */
.lw-page .pagi nav { display:flex; justify-content:center; gap:4px; flex-wrap:wrap; margin-top:32px; }
.lw-page .pagi nav span,
.lw-page .pagi nav a {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:36px; height:36px; padding:0 10px; border-radius:var(--r-sm);
    font-size:13px; font-weight:600; border:1.5px solid var(--border-2);
    text-decoration:none; transition:all var(--t); color:var(--muted);
    background:var(--surface); box-shadow:var(--sh-xs);
}
.lw-page .pagi nav a:hover { border-color:rgba(37,99,235,.2); color:var(--blue); background:rgba(37,99,235,.04); transform:translateY(-1px); }
.lw-page .pagi [aria-current="page"]>span { background:var(--blue)!important;color:#fff!important;border-color:var(--blue)!important;box-shadow:0 4px 12px rgba(37,99,235,.3)!important; }
/* Divider */
.lw-page .lw-div { height:1px; background:linear-gradient(90deg,transparent,var(--border-2),transparent); border:none; margin:48px 0; }
@media(max-width:640px){
    .lw-page .lw-hero { padding:48px 0 80px; }
    .lw-page .lw-hero-title { font-size:2.3rem; }
    .lw-page .lw-stats { flex-direction:column; width:100%; }
    .lw-page .lw-stat::after { display:none; }
}
</style>
<div class="lw-page">
{{-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ --}}
<section class="lw-hero">
    <div class="lw-hero-grid"></div>
    <div class="lw-orb lw-orb-1"></div>
    <div class="lw-orb lw-orb-2"></div>
    <div class="lw-orb lw-orb-3"></div>
    <div class="lw-scan"></div>
    <div class="lw-noise"></div>
    <div class="lw-hero-fade"></div>
    <div class="lw-container lw-hero-inner">
        <div style="max-width:620px;">
            <div style="animation:lw-fadeUp .7s cubic-bezier(0.16,1,0.3,1) both;">
                <div class="lw-badge">
                    <div class="lw-badge-dot"></div>
                    Karir &amp; Peluang · MahasiswaHub
                </div>
            </div>
            <div style="animation:lw-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .08s both;">
                <h1 class="lw-hero-title">
                    Lowongan<br>
                    <span class="serif grad">Magang &amp; Kerja</span>
                </h1>
            </div>
            <div style="animation:lw-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .16s both;">
                <p class="lw-hero-lead">Temukan kesempatan magang, part-time, atau full-time terbaik dari ratusan perusahaan partner kami.</p>
            </div>
            <div style="animation:lw-fadeUp .7s cubic-bezier(0.16,1,0.3,1) .22s both;">
                <div class="lw-cta-row">
                    <a href="#jobs" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                        Cari Lowongan
                    </a>
                    @auth
                    <a href="/lowongan/buat/form" class="btn btn-dark">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        Post Lowongan
                    </a>
                    @endauth
                </div>
            </div>
            <div style="animation:lw-fadeUp .8s cubic-bezier(0.16,1,0.3,1) .3s both;">
                <div class="lw-stats">
                    <div class="lw-stat">
                        <div class="lw-stat-num">{{ $lowongans->total() }}+</div>
                        <div class="lw-stat-label">Lowongan Aktif</div>
                    </div>
                    <div class="lw-stat">
                        <div class="lw-stat-num">50+</div>
                        <div class="lw-stat-label">Perusahaan Partner</div>
                    </div>
                    <div class="lw-stat">
                        <div class="lw-stat-num">4</div>
                        <div class="lw-stat-label">Tipe Pekerjaan</div>
                    </div>
                    <div class="lw-stat">
                        <div class="lw-stat-num">Free</div>
                        <div class="lw-stat-label">Daftar &amp; Lamar</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- ════════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════ --}}
<div class="lw-wrap" id="jobs">
    {{-- Company ticker --}}
    <div class="ticker-wrap sr">
        <span class="ticker-label">Partner</span>
        <div style="overflow:hidden;flex:1;display:flex;">
            <div class="ticker-track">
                @foreach([
                    ['🏦','Bank BRI'],['📡','Telkom'],['💡','PLN'],['🛒','Tokopedia'],
                    ['🚗','Gojek'],['🏗️','Waskita'],['💊','Kalbe Farma'],['🌏','Pertamina'],
                    ['✈️','Garuda'],['🔧','PT INTI'],
                    ['🏦','Bank BRI'],['📡','Telkom'],['💡','PLN'],['🛒','Tokopedia'],
                    ['🚗','Gojek'],['🏗️','Waskita'],['💊','Kalbe Farma'],['🌏','Pertamina'],
                    ['✈️','Garuda'],['🔧','PT INTI'],
                ] as [$icon, $name])
                <div class="ticker-item">
                    <div class="ticker-icon">{{ $icon }}</div>
                    {{ $name }}
                </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- Category pills --}}
    <div class="cat-strip sr d1">
        <a href="/lowongan" class="cat-pill {{ !request('tipe') ? 'active' : '' }}">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
            Semua
        </a>
        @foreach([
            ['Magang','🎓'],['Part-time','⏰'],['Full-time','💼'],['Remote','🌐'],
        ] as [$tipe, $icon])
        <a href="/lowongan?tipe={{ $tipe }}" class="cat-pill {{ request('tipe') === $tipe ? 'active' : '' }}">
            {{ $icon }} {{ $tipe }}
        </a>
        @endforeach
    </div>
    {{-- Filter --}}
    <div class="filter-surface sr d2">
        <form method="GET">
            <div class="f-row">
                <div>
                    <label class="f-label">Cari Lowongan</label>
                    <div class="f-search-wrap">
                        <svg class="f-icon" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <input type="search" name="search" class="f-input" value="{{ request('search') }}" placeholder="Posisi, perusahaan, lokasi...">
                    </div>
                </div>
                <div>
                    <label class="f-label">Tipe Pekerjaan</label>
                    <select name="tipe" class="f-input">
                        <option value="">Semua Tipe</option>
                        @foreach(['Magang','Part-time','Full-time','Remote'] as $t)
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
                    <a href="/lowongan" class="btn btn-ghost">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </a>
                    @endif
                </div>
            </div>
            <div class="active-chips">
                @if(request('search'))<span class="chip">🔍 "{{ request('search') }}"</span>@endif
                @if(request('tipe'))<span class="chip">📂 {{ request('tipe') }}</span>@endif
                <span class="result-count">— <strong>{{ $lowongans->total() }}</strong> lowongan ditemukan</span>
            </div>
        </form>
    </div>
    {{-- Section header --}}
    <div class="section-head sr d3">
        <div class="section-title">
            💼 {{ request()->hasAny(['search','tipe']) ? 'Hasil Pencarian' : 'Semua Lowongan' }}
            <span class="count-badge">{{ $lowongans->total() }}</span>
        </div>
        @auth
        <a href="/lowongan/buat/form" class="btn btn-ghost btn-sm">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Post Lowongan
        </a>
        @endauth
    </div>
    {{-- Job grid --}}
    <div class="job-grid">
        @forelse($lowongans as $i => $l)
        @php $daysLeft = $l->deadline ? (int) now()->diffInDays($l->deadline, false) : null; @endphp
        <a href="/lowongan/{{ $l->id }}" class="job-card" data-idx="{{ $i }}">
            <div class="job-card-head">
                <div class="job-logo">
                    @if($l->logo)<img src="{{ asset($l->logo) }}" alt="{{ $l->perusahaan }}">
                    @else 🏢
                    @endif
                </div>
                <div class="job-title-area">
                    <p class="job-title">{{ $l->judul }}</p>
                    <p class="job-company">{{ $l->perusahaan }}</p>
                </div>
            </div>
            <div class="job-badges">
                <span class="job-badge {{ $l->tipe_badge }}">{{ $l->tipe }}</span>
                <span class="job-badge-loc">
                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $l->lokasi }}
                </span>
            </div>
            <p class="job-desc">{{ strip_tags(Str::limit($l->deskripsi, 110)) }}</p>
            <div class="job-card-foot">
                @if($l->deadline)
                <div class="job-deadline {{ $daysLeft <= 7 ? 'urgent' : '' }}">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ $l->deadline->format('d M Y') }}
                    @if($daysLeft <= 7 && $daysLeft >= 0)
                    <span class="deadline-pill">{{ $daysLeft }}h lagi</span>
                    @endif
                </div>
                @else
                <div class="job-deadline open">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Open
                </div>
                @endif
                <span class="job-cta">
                    Lihat Detail
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>
        @empty
        <div class="empty-state" style="grid-column:1/-1;">
            <div class="empty-icon">💼</div>
            <div class="empty-title">Belum ada lowongan</div>
            <p class="empty-desc">Coba ubah filter atau reset pencarian untuk melihat semua lowongan.</p>
            <a href="/lowongan" class="btn btn-primary">Reset Filter</a>
        </div>
        @endforelse
    </div>
    @if($lowongans->hasPages())
    <div class="pagi">{{ $lowongans->links() }}</div>
    @endif
    {{-- Tips --}}
    <hr class="lw-div">
    <div class="section-head sr">
        <div class="section-title">💡 Tips Sukses Melamar</div>
    </div>
    <div class="tips-grid sr d1">
        @foreach([
            ['📄','Buat CV yang ATS-Friendly','Gunakan format sederhana, hindari tabel dan gambar berlebihan. Sertakan kata kunci dari deskripsi pekerjaan agar lolos sistem seleksi otomatis.','tip-blue','tip-icon-blue'],
            ['💬','Siapkan Elevator Pitch','Latih cerita "Ceritakan tentang dirimu" dalam 60 detik. Fokus pada pengalaman relevan dan mengapa kamu cocok untuk posisi tersebut.','tip-green','tip-icon-green'],
            ['🔗','Perkuat LinkedIn & Portfolio','Lengkapi profil LinkedIn hingga 100%, minta rekomendasi dari mentor, dan tampilkan project terbaikmu dengan deskripsi yang jelas.','tip-amber','tip-icon-amber'],
        ] as [$icon, $title, $body, $cardClass, $iconClass])
        <div class="tip-card {{ $cardClass }}">
            <div class="tip-icon {{ $iconClass }}">{{ $icon }}</div>
            <div class="tip-title">{{ $title }}</div>
            <p class="tip-body">{{ $body }}</p>
        </div>
        @endforeach
    </div>
    {{-- CTA banner --}}
    <hr class="lw-div">
    <div class="lw-cta sr">
        <div class="lw-cta-orb" style="top:-120px;left:-80px;background:radial-gradient(circle,rgba(37,99,235,.22),transparent 65%);width:400px;height:400px;"></div>
        <div class="lw-cta-orb" style="bottom:-100px;right:-60px;background:radial-gradient(circle,rgba(124,58,237,.15),transparent 65%);width:350px;height:350px;"></div>
        <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);background-size:48px 48px;pointer-events:none;"></div>
        <div style="position:relative;z-index:2;">
            <div class="eyebrow-dark" style="margin-bottom:14px;">Untuk Perusahaan &amp; HRD</div>
            <div class="lw-cta-title">Cari talent terbaik<br><span class="serif" style="background:linear-gradient(135deg,#60a5fa,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">dari komunitas kami.</span></div>
            <p class="lw-cta-sub">Pasang lowongan gratis dan jangkau ribuan kandidat aktif mahasiswa Indonesia.</p>
        </div>
        <div class="lw-cta-actions" style="position:relative;z-index:2;">
            @auth
            <a href="/lowongan/buat/form" class="btn btn-white">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Post Lowongan Sekarang
            </a>
            @else
            <a href="/register" class="btn btn-white">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Daftar &amp; Post Gratis
            </a>
            @endauth
            <a href="#lw-faq" class="btn btn-dark">Pelajari Lebih →</a>
        </div>
    </div>
    {{-- FAQ --}}
    <hr class="lw-div">
    <div class="section-head sr" id="lw-faq">
        <div class="section-title">💬 Pertanyaan Umum</div>
    </div>
    <div class="faq-list sr d1">
        @foreach([
            ['Apakah platform ini gratis untuk pelamar?','Ya, sepenuhnya gratis. Kamu bisa melihat dan melamar semua lowongan tanpa biaya apapun. Cukup daftar akun dan mulai lamar.'],
            ['Bagaimana cara melamar lowongan?','Klik "Lihat Detail" pada lowongan yang kamu minati, baca persyaratan, lalu ikuti instruksi lamaran yang tertera di halaman detail.'],
            ['Berapa lama proses seleksi biasanya?','Tergantung perusahaan dan posisi, proses seleksi bisa memakan 1–4 minggu. Pastikan kamu melamar jauh sebelum batas waktu deadline.'],
            ['Bisakah saya melamar lebih dari satu lowongan?','Tentu! Kamu bisa melamar sebanyak lowongan yang kamu inginkan selama memenuhi kualifikasi. Sesuaikan CV untuk tiap posisi.'],
        ] as $idx => [$q, $a])
        <div class="faq-item" id="lw-faq-{{ $idx }}">
            <button class="faq-q" onclick="lwToggleFaq('lw-faq-{{ $idx }}')">
                <span>{{ $q }}</span>
                <div class="faq-icon-wrap">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                </div>
            </button>
            <div class="faq-a">{{ $a }}</div>
        </div>
        @endforeach
    </div>
</div>{{-- /lw-wrap --}}
</div>{{-- /lw-page --}}
<script>
(function(){
    'use strict';
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
        });
    }, { threshold:0.06, rootMargin:'0px 0px -24px 0px' });
    document.querySelectorAll('.lw-page .sr').forEach(el => io.observe(el));
    /* Job card stagger */
    const cards = document.querySelectorAll('.lw-page .job-card');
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
    window.lwToggleFaq = function(id) {
        const item = document.getElementById(id);
        const wasOpen = item.classList.contains('open');
        document.querySelectorAll('.lw-page .faq-item.open').forEach(el => el.classList.remove('open'));
        if (!wasOpen) item.classList.add('open');
    };
    /* Smooth scroll */
    document.querySelectorAll('.lw-page a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const id = a.getAttribute('href').slice(1);
            const target = document.getElementById(id);
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior:'smooth', block:'start' }); }
        });
    });
})();
</script>
</x-layouts>