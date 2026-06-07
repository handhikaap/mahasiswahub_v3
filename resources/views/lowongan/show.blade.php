<x-layouts title="{{ $lowongan->judul }}">
@php
    $selisihHari = $lowongan->created_at->startOfDay()->diffInDays(now()->startOfDay());
    $teksHariLalu = $selisihHari == 0 ? 'Hari Ini' : $selisihHari;
    $labelHariLalu = $selisihHari == 0 ? 'Baru diposting' : 'Hari lalu';
    $sisaHari = null;
    $isDitutup = false;
    if($lowongan->deadline) {
        $isDitutup = $lowongan->deadline->startOfDay()->isPast() && !$lowongan->deadline->isToday();
        $sisaHari = (int) now()->startOfDay()->diffInDays($lowongan->deadline->startOfDay(), false);
    }
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ══════════════════════════════════════════════════════════
   SCOPED TO .ld-page ONLY — navbar & footer tetap aman
══════════════════════════════════════════════════════════ */
.ld-page {
    --bg:      #f5f6fa;
    --bg-2:    #eef0f7;
    --surface: #ffffff;
    --border:  rgba(0,0,0,0.07);
    --border-2:rgba(0,0,0,0.11);
    --ink:     #08090d;
    --ink-2:   #161620;
    --muted:   #6b7280;
    --faint:   #9ca3af;
    --blue:    #2563eb;
    --blue-d:  #1d4ed8;
    --cyan:    #06b6d4;
    --violet:  #7c3aed;
    --emerald: #059669;
    --rose:    #e11d48;
    --amber:   #d97706;
    --hero-bg: #06060c;
    --sh-xs:   0 1px 3px rgba(0,0,0,0.04);
    --sh-sm:   0 2px 8px rgba(0,0,0,0.06),0 1px 2px rgba(0,0,0,0.04);
    --sh-md:   0 4px 20px rgba(0,0,0,0.07),0 1px 4px rgba(0,0,0,0.04);
    --sh-lg:   0 8px 32px rgba(0,0,0,0.09),0 2px 6px rgba(0,0,0,0.04);
    --sh-xl:   0 20px 64px rgba(0,0,0,0.10),0 4px 12px rgba(0,0,0,0.05);
    --r-sm: 8px; --r-md: 12px; --r-lg: 16px;
    --r-xl: 20px; --r-2xl: 24px; --r-3xl: 32px;
    --ease:  cubic-bezier(0.16,1,0.3,1);
    --ease-b:cubic-bezier(0.34,1.56,0.64,1);
    font-family:'Inter',-apple-system,system-ui,sans-serif;
    -webkit-font-smoothing:antialiased;
    background:var(--bg);
    color:var(--ink);
}
.ld-page *, .ld-page *::before, .ld-page *::after { box-sizing:border-box; }
/* ── Keyframes ── */
@keyframes ld-fadeUp  { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:none;} }
@keyframes ld-orbA    { 0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(50px,-35px) scale(1.08);} }
@keyframes ld-orbB    { 0%,100%{transform:translate(0,0);}50%{transform:translate(-40px,28px) scale(1.05);} }
@keyframes ld-scan    { 0%{top:-2%;}100%{top:103%;} }
@keyframes ld-blink   { 0%,100%{opacity:1;}50%{opacity:.2;} }
@keyframes ld-pulse   { 0%,100%{transform:scale(1);opacity:.5;}50%{transform:scale(1.7);opacity:0;} }
@keyframes ld-grad    { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes ld-ring    { 0%{box-shadow:0 0 0 0 rgba(239,68,68,.6);}70%{box-shadow:0 0 0 6px rgba(239,68,68,0);}100%{box-shadow:0 0 0 0 rgba(239,68,68,0);} }
@keyframes ld-shimmer { 0%{transform:translateX(-100%);}100%{transform:translateX(220%);} }
@keyframes ld-bounce  { 0%,100%{transform:translateY(0);}50%{transform:translateY(-3px);} }
@keyframes ld-check   { from{transform:scale(0);opacity:0;}to{transform:scale(1);opacity:1;} }
.ld-page .au1 { animation:ld-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .04s both; }
.ld-page .au2 { animation:ld-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .12s both; }
.ld-page .au3 { animation:ld-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .20s both; }
.ld-page .au4 { animation:ld-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .28s both; }
.ld-page .au5 { animation:ld-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .36s both; }
/* ── Scroll reveal ── */
.ld-page .sr { opacity:0;transform:translateY(18px);transition:opacity .6s var(--ease),transform .6s var(--ease); }
.ld-page .sr.on { opacity:1;transform:none; }
.ld-page .d1 { transition-delay:.06s!important; }
.ld-page .d2 { transition-delay:.13s!important; }
.ld-page .d3 { transition-delay:.20s!important; }
/* ── Layout ── */
.ld-page .ld-container { max-width:1180px;margin:0 auto;padding:0 24px; }
.ld-page .ld-wrap      { max-width:1180px;margin:0 auto;padding:0 24px 96px; }
@media(min-width:1024px){ .ld-page .ld-container,.ld-page .ld-wrap { padding-left:40px;padding-right:40px; } }
.ld-page .serif { font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400; }
.ld-page .grad-text {
    background:linear-gradient(135deg,#60a5fa 0%,#22d3ee 50%,#a78bfa 100%);
    background-size:200% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:ld-grad 6s ease infinite;
}
/* ══════════════════════════════════════
   HERO
══════════════════════════════════════ */
.ld-page .ld-hero {
    background:var(--hero-bg);
    position:relative;overflow:hidden;padding:56px 0 100px;
}
.ld-page .ld-hero-grid {
    position:absolute;inset:0;pointer-events:none;
    background-image:
        linear-gradient(rgba(255,255,255,.022) 1px,transparent 1px),
        linear-gradient(90deg,rgba(255,255,255,.022) 1px,transparent 1px);
    background-size:52px 52px;
    -webkit-mask-image:radial-gradient(ellipse 85% 70% at 50% 40%,black,transparent);
    mask-image:radial-gradient(ellipse 85% 70% at 50% 40%,black,transparent);
}
.ld-page .ld-orb { position:absolute;border-radius:50%;pointer-events:none;filter:blur(85px); }
.ld-page .ld-orb-1 { width:640px;height:640px;top:-220px;left:-120px;background:radial-gradient(circle,rgba(37,99,235,.22),transparent 65%);animation:ld-orbA 24s ease-in-out infinite; }
.ld-page .ld-orb-2 { width:480px;height:480px;top:-80px;right:-100px;background:radial-gradient(circle,rgba(6,182,212,.15),transparent 65%);animation:ld-orbB 30s ease-in-out infinite; }
.ld-page .ld-orb-3 { width:360px;height:360px;bottom:-80px;left:38%;background:radial-gradient(circle,rgba(124,58,237,.12),transparent 65%);animation:ld-orbA 20s ease-in-out 5s infinite; }
.ld-page .ld-scan {
    position:absolute;left:0;right:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(96,165,250,.45) 25%,rgba(34,211,238,.7) 50%,rgba(96,165,250,.45) 75%,transparent);
    animation:ld-scan 9s linear infinite;pointer-events:none;z-index:2;
}
.ld-page .ld-noise {
    position:absolute;inset:0;opacity:.018;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:180px 180px;
}
.ld-page .ld-hero-fade {
    position:absolute;bottom:0;left:0;right:0;height:130px;
    background:linear-gradient(to bottom,transparent,var(--bg));
    z-index:5;pointer-events:none;
}
.ld-page .ld-hero-inner { position:relative;z-index:10; }
/* Back link */
.ld-page .ld-back {
    display:inline-flex;align-items:center;gap:7px;
    font-size:12.5px;font-weight:600;color:rgba(255,255,255,.38);
    text-decoration:none;padding:6px 14px;border-radius:99px;
    border:1px solid rgba(255,255,255,.09);background:rgba(255,255,255,.04);
    transition:all .22s;margin-bottom:32px;
}
.ld-page .ld-back:hover { color:rgba(255,255,255,.7);background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15); }
.ld-page .ld-back svg { transition:transform .22s var(--ease-b); }
.ld-page .ld-back:hover svg { transform:translateX(-3px); }
/* Eyebrow */
.ld-page .ld-eyebrow {
    display:inline-flex;align-items:center;gap:8px;
    font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
    color:rgba(255,255,255,.45);padding:6px 14px;border-radius:99px;
    background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.10);
    margin-bottom:20px;
}
.ld-page .ld-dot {
    width:6px;height:6px;border-radius:50%;
    background:#22d3ee;box-shadow:0 0 8px rgba(34,211,238,.9);
    animation:ld-blink 2.2s ease-in-out infinite;position:relative;
}
.ld-page .ld-dot::before {
    content:'';position:absolute;inset:-4px;border-radius:50%;
    border:1px solid rgba(34,211,238,.3);animation:ld-pulse 2.2s ease-out infinite;
}
/* Hero title */
.ld-page .ld-hero-title {
    font-size:clamp(1.9rem,4.2vw,3.2rem);
    font-weight:800;letter-spacing:-.045em;line-height:1.08;
    color:#fff;margin-bottom:16px;
}
/* Company row */
.ld-page .ld-company-row {
    display:flex;align-items:center;gap:14px;margin-bottom:24px;
}
.ld-page .ld-logo {
    width:52px;height:52px;border-radius:14px;
    background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);
    display:flex;align-items:center;justify-content:center;
    font-size:22px;flex-shrink:0;overflow:hidden;
}
.ld-page .ld-logo img { width:100%;height:100%;object-fit:cover; }
.ld-page .ld-company-name {
    font-size:16px;font-weight:700;color:rgba(255,255,255,.7);letter-spacing:-.015em;
}
.ld-page .ld-company-sub { font-size:12px;color:rgba(255,255,255,.3);font-weight:500; }
/* Status pills */
.ld-page .ld-pills { display:flex;gap:8px;flex-wrap:wrap;margin-bottom:28px; }
.ld-page .ld-pill {
    display:inline-flex;align-items:center;gap:5px;
    padding:6px 13px;border-radius:99px;
    font-size:11.5px;font-weight:700;letter-spacing:.02em;border:1px solid;
}
.ld-page .ld-pill-tipe   { background:rgba(37,99,235,.14);border-color:rgba(37,99,235,.3);color:#93c5fd; }
.ld-page .ld-pill-loc    { background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:rgba(255,255,255,.55); }
.ld-page .ld-pill-prodi  { background:rgba(124,58,237,.14);border-color:rgba(124,58,237,.3);color:#c4b5fd; }
.ld-page .ld-pill-hot    { background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.3);color:#fca5a5; }
.ld-page .ld-pill-safe   { background:rgba(5,150,105,.1);border-color:rgba(5,150,105,.25);color:#6ee7b7; }
.ld-page .ld-pill-closed { background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.08);color:rgba(255,255,255,.3); }
/* Stat strip in hero */
.ld-page .ld-hero-stats {
    display:flex;gap:0;
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
    border-radius:var(--r-xl);overflow:hidden;width:fit-content;
}
.ld-page .ld-hstat { padding:16px 26px;position:relative;text-align:center; }
.ld-page .ld-hstat::after { content:'';position:absolute;top:20%;bottom:20%;right:0;width:1px;background:rgba(255,255,255,.07); }
.ld-page .ld-hstat:last-child::after { display:none; }
.ld-page .ld-hstat-num { font-size:1.4rem;font-weight:900;color:#fff;letter-spacing:-.04em;line-height:1; }
.ld-page .ld-hstat-lbl { font-size:10px;color:rgba(255,255,255,.3);font-weight:500;letter-spacing:.04em;margin-top:3px; }
.ld-page .ld-hstat-num.c-blue   { color:#93c5fd; }
.ld-page .ld-hstat-num.c-green  { color:#6ee7b7; }
.ld-page .ld-hstat-num.c-amber  { color:#fcd34d; }
.ld-page .ld-hstat-num.c-red    { color:#fca5a5; }
.ld-page .ld-hstat-num.c-muted  { color:rgba(255,255,255,.3); }
@media(max-width:600px){
    .ld-page .ld-hero-stats { flex-direction:column;width:100%; }
    .ld-page .ld-hstat::after { display:none; }
    .ld-page .ld-hstat { padding:12px 18px;text-align:left; }
}
/* ══════════════════════════════════════
   MAIN LAYOUT
══════════════════════════════════════ */
.ld-page .ld-layout {
    display:grid;grid-template-columns:1fr;gap:24px;
    margin-top:-52px;position:relative;z-index:20;
}
@media(min-width:1024px){ .ld-page .ld-layout { grid-template-columns:1fr 340px;gap:28px; } }
/* Card base */
.ld-page .ld-card {
    background:var(--surface);border:1.5px solid var(--border);
    border-radius:var(--r-2xl);box-shadow:var(--sh-sm);
    position:relative;overflow:hidden;
}
.ld-page .ld-card-top::before {
    content:'';position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    background-size:200% auto;animation:ld-grad 4s linear infinite;
}
/* Section label */
.ld-page .ld-sec-lbl {
    font-size:10.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
    color:var(--blue);display:flex;align-items:center;gap:7px;margin-bottom:18px;
}
.ld-page .ld-sec-lbl::before { content:'';display:block;width:3px;height:14px;background:linear-gradient(to bottom,var(--blue),var(--cyan));border-radius:99px; }
/* Content padding */
.ld-page .ld-pad { padding:28px 32px; }
.ld-page .ld-pad-sm { padding:20px 24px; }
@media(max-width:640px){ .ld-page .ld-pad { padding:22px 18px; } }
/* Divider */
.ld-page .ld-div { height:1px;background:var(--border);border:none;margin:0; }
/* Prose */
.ld-page .ld-prose {
    font-size:14.5px;color:var(--muted);line-height:1.82;letter-spacing:-.005em;
}
.ld-page .ld-prose p,
.ld-page .ld-prose br + br { margin-bottom:.8em; }
/* ── Tips grid ── */
.ld-page .ld-tips { display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:6px; }
@media(max-width:640px){ .ld-page .ld-tips { grid-template-columns:1fr; } }
.ld-page .ld-tip {
    display:flex;align-items:flex-start;gap:13px;
    padding:15px 18px;border-radius:var(--r-lg);
    background:var(--bg);border:1px solid var(--border);
    transition:all .28s var(--ease);cursor:default;
}
.ld-page .ld-tip:hover { background:var(--surface);border-color:rgba(37,99,235,.13);box-shadow:var(--sh-md);transform:translateY(-3px); }
.ld-page .ld-tip-icon { font-size:1.35rem;flex-shrink:0;line-height:1;margin-top:1px; }
.ld-page .ld-tip-title { font-size:13px;font-weight:700;color:var(--ink-2);margin-bottom:4px;letter-spacing:-.01em; }
.ld-page .ld-tip-body  { font-size:12px;color:var(--muted);line-height:1.56; }
/* ── Checklist ── */
.ld-page .ld-checklist { list-style:none;padding:0;margin:14px 0 0;display:flex;flex-direction:column;gap:8px; }
.ld-page .ld-cl-item {
    display:flex;align-items:center;gap:13px;
    padding:13px 16px;border-radius:var(--r-md);
    background:var(--bg);border:1.5px solid var(--border);
    font-size:13.5px;font-weight:600;color:var(--muted);
    cursor:pointer;transition:all .22s;user-select:none;
}
.ld-page .ld-cl-item:hover { background:var(--surface);border-color:var(--border-2);box-shadow:var(--sh-xs); }
.ld-page .ld-cl-item.done { background:rgba(5,150,105,.05);border-color:rgba(5,150,105,.2);color:var(--emerald); }
.ld-page .ld-cl-box {
    width:22px;height:22px;border-radius:7px;
    border:2px solid rgba(0,0,0,.16);
    background:var(--surface);display:flex;align-items:center;justify-content:center;
    flex-shrink:0;transition:all .2s;
}
.ld-page .ld-cl-item.done .ld-cl-box { background:var(--emerald);border-color:var(--emerald); }
.ld-page .ld-cl-icon { display:none; }
.ld-page .ld-cl-item.done .ld-cl-icon { display:block;animation:ld-check .25s var(--ease-b) both; }
/* Progress */
.ld-page .ld-prog { margin-top:20px;padding-top:18px;border-top:1px dashed var(--border-2); }
.ld-page .ld-prog-labels { display:flex;justify-content:space-between;font-size:12px;font-weight:600;color:var(--muted);margin-bottom:8px; }
.ld-page .ld-prog-track { height:7px;background:var(--bg-2, #eef0f7);border-radius:99px;overflow:hidden; }
.ld-page .ld-prog-fill { height:100%;background:linear-gradient(90deg,var(--emerald),#34d399);border-radius:99px;transition:width .5s var(--ease); }
/* Copy box */
.ld-page .ld-copy {
    display:flex;align-items:center;gap:10px;margin-top:14px;
    background:var(--bg);border:1.5px solid var(--border-2);
    border-radius:var(--r-md);padding:8px 8px 8px 14px;
    transition:border-color .2s;
}
.ld-page .ld-copy:hover { border-color:rgba(37,99,235,.2); }
.ld-page .ld-copy-url { font-size:12.5px;color:var(--muted);flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-family:monospace; }
.ld-page .ld-copy-btn {
    flex-shrink:0;padding:7px 15px;border-radius:10px;
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff;font-size:12.5px;font-weight:700;border:none;cursor:pointer;
    font-family:'Inter',sans-serif;
    box-shadow:0 2px 8px rgba(37,99,235,.2);
    transition:all .22s var(--ease);position:relative;overflow:hidden;
}
.ld-page .ld-copy-btn::after { content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transition:left .5s var(--ease); }
.ld-page .ld-copy-btn:hover { transform:translateY(-1px);box-shadow:0 4px 14px rgba(37,99,235,.3); }
.ld-page .ld-copy-btn:hover::after { left:150%; }
.ld-page .ld-copy-btn.copied { background:linear-gradient(135deg,#059669,#34d399); }
/* ── Sidebar ── */
.ld-page .ld-sidebar { display:flex;flex-direction:column;gap:16px; }
/* Info list */
.ld-page .ld-info-list { display:flex;flex-direction:column;gap:0; }
.ld-page .ld-info-item {
    display:flex;align-items:flex-start;gap:12px;
    padding:13px 0;border-bottom:1px solid var(--border);
}
.ld-page .ld-info-item:last-child { border-bottom:none;padding-bottom:0; }
.ld-page .ld-info-icon {
    width:36px;height:36px;border-radius:11px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;font-size:15px;
    border:1px solid var(--border);transition:transform .3s var(--ease-b);
}
.ld-page .ld-info-item:hover .ld-info-icon { transform:scale(1.1) rotate(-4deg); }
.ld-page .ld-info-lbl { font-size:10.5px;color:var(--faint);font-weight:600;letter-spacing:.03em;margin-bottom:3px; }
.ld-page .ld-info-val { font-size:13.5px;font-weight:700;color:var(--ink-2);line-height:1.3; }
.ld-page .ld-info-sub { font-size:11.5px;color:var(--muted);margin-top:2px; }
/* Countdown */
.ld-page .ld-countdown {
    margin-top:18px;padding:15px;border-radius:var(--r-md);
    background:rgba(239,68,68,.05);border:1.5px solid rgba(239,68,68,.16);
    text-align:center;
}
.ld-page .ld-countdown-lbl { font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#ef4444;margin-bottom:5px; }
.ld-page .ld-countdown-val { font-size:1.4rem;font-weight:900;color:#ef4444;letter-spacing:-.03em;font-variant-numeric:tabular-nums; }
/* Status banner */
.ld-page .ld-status {
    display:flex;align-items:center;gap:12px;padding:14px;
    border-radius:var(--r-md);border:1.5px solid;
    transition:all .22s;
}
.ld-page .ld-status.open   { background:rgba(5,150,105,.05);border-color:rgba(5,150,105,.2); }
.ld-page .ld-status.closed { background:rgba(239,68,68,.05);border-color:rgba(239,68,68,.18); }
.ld-page .ld-status-emoji  { font-size:1.3rem;flex-shrink:0; }
.ld-page .ld-status-title  { font-size:13.5px;font-weight:800;line-height:1.2; }
.ld-page .open  .ld-status-title  { color:var(--emerald); }
.ld-page .closed .ld-status-title { color:#ef4444; }
.ld-page .ld-status-sub    { font-size:12px;font-weight:500;color:var(--muted); }
.ld-page .ld-status-sub.open-sub   { color:#059669; }
.ld-page .ld-status-sub.closed-sub { color:#ef4444; }
/* Pulse dot */
.ld-page .ld-pulse {
    display:inline-block;width:7px;height:7px;border-radius:50%;
    background:#ef4444;margin-right:5px;animation:ld-ring 2s ease-in-out infinite;vertical-align:middle;
}
/* CTA Buttons */
.ld-page .ld-btn-main {
    display:flex;align-items:center;justify-content:center;gap:8px;
    width:100%;padding:13px 20px;border-radius:var(--r-lg);
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff;font-size:13.5px;font-weight:700;
    text-decoration:none;border:none;cursor:pointer;
    font-family:'Inter',sans-serif;
    box-shadow:0 1px 3px rgba(37,99,235,.2),0 6px 20px rgba(37,99,235,.25),inset 0 1px 0 rgba(255,255,255,.14);
    transition:all .28s var(--ease);position:relative;overflow:hidden;
    margin-top:18px;
}
.ld-page .ld-btn-main::after { content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);transition:left .5s var(--ease); }
.ld-page .ld-btn-main:hover { transform:translateY(-2px);box-shadow:0 2px 8px rgba(37,99,235,.25),0 12px 32px rgba(37,99,235,.35); }
.ld-page .ld-btn-main:hover::after { left:150%; }
.ld-page .ld-btn-main.disabled { background:linear-gradient(135deg,#9ca3af,#6b7280);cursor:not-allowed;box-shadow:none;pointer-events:none; }
.ld-page .ld-btn-wa {
    display:flex;align-items:center;justify-content:center;gap:8px;
    width:100%;padding:11px 20px;border-radius:var(--r-lg);
    background:var(--surface);color:#16a34a;
    font-size:13px;font-weight:700;font-family:'Inter',sans-serif;
    text-decoration:none;margin-top:10px;
    border:1.5px solid rgba(22,163,74,.2);
    box-shadow:0 2px 8px rgba(22,163,74,.07);
    transition:all .25s var(--ease);
}
.ld-page .ld-btn-wa:hover { background:rgba(22,163,74,.05);border-color:rgba(22,163,74,.35);transform:translateY(-2px);box-shadow:0 4px 14px rgba(22,163,74,.15); }
/* Skill badges */
.ld-page .ld-skills { display:flex;flex-wrap:wrap;gap:8px;margin-top:6px; }
.ld-page .ld-skill {
    padding:5px 13px;border-radius:99px;
    font-size:12px;font-weight:700;border:1px solid;letter-spacing:.01em;
    cursor:default;transition:transform .25s var(--ease-b),box-shadow .2s;
}
.ld-page .ld-skill:hover { transform:translateY(-2px);box-shadow:var(--sh-sm); }
.ld-page .sk-blue   { background:rgba(37,99,235,.07); color:var(--blue);   border-color:rgba(37,99,235,.15); }
.ld-page .sk-green  { background:rgba(5,150,105,.07); color:var(--emerald);border-color:rgba(5,150,105,.15); }
.ld-page .sk-violet { background:rgba(124,58,237,.07);color:var(--violet); border-color:rgba(124,58,237,.15); }
.ld-page .sk-amber  { background:rgba(217,119,6,.07); color:var(--amber);  border-color:rgba(217,119,6,.15); }
@media(max-width:640px){
    .ld-page .ld-hero { padding:44px 0 84px; }
    .ld-page .ld-hero-title { font-size:1.8rem; }
    .ld-page .ld-hstat-num { font-size:1.2rem; }
}
</style>
<div class="ld-page">
{{-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ --}}
<section class="ld-hero">
    <div class="ld-hero-grid"></div>
    <div class="ld-orb ld-orb-1"></div>
    <div class="ld-orb ld-orb-2"></div>
    <div class="ld-orb ld-orb-3"></div>
    <div class="ld-scan"></div>
    <div class="ld-noise"></div>
    <div class="ld-hero-fade"></div>
    <div class="ld-container ld-hero-inner">
        <div class="au1">
            <a href="/lowongan" class="ld-back">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
                Kembali ke Lowongan
            </a>
        </div>
        <div class="au2">
            <div class="ld-eyebrow">
                <span class="ld-dot"></span>
                Lowongan · {{ $lowongan->tipe }}
            </div>
        </div>
        <div class="au3">
            <div class="ld-company-row">
                <div class="ld-logo">
                    @if($lowongan->logo)
                        <img src="{{ asset($lowongan->logo) }}" alt="{{ $lowongan->perusahaan }}">
                    @else
                        🏢
                    @endif
                </div>
                <div>
                    <div class="ld-company-name">{{ $lowongan->perusahaan }}</div>
                    <div class="ld-company-sub">{{ $lowongan->lokasi }}</div>
                </div>
            </div>
            <h1 class="ld-hero-title">{{ $lowongan->judul }}</h1>
        </div>
        <div class="ld-pills au4">
            <span class="ld-pill ld-pill-tipe">{{ $lowongan->tipe }}</span>
            <span class="ld-pill ld-pill-loc">📍 {{ $lowongan->lokasi }}</span>
            @if($lowongan->prodi)
                <span class="ld-pill ld-pill-prodi">📖 {{ $lowongan->prodi }}</span>
            @endif
            @if($lowongan->deadline && !$isDitutup && $sisaHari <= 7)
                <span class="ld-pill ld-pill-hot">⏰ {{ $sisaHari }} hari lagi</span>
            @elseif($isDitutup)
                <span class="ld-pill ld-pill-closed">✓ Ditutup</span>
            @else
                <span class="ld-pill ld-pill-safe">✅ Masih Dibuka</span>
            @endif
        </div>
        <div class="au5">
            <div class="ld-hero-stats">
                <div class="ld-hstat">
                    <div class="ld-hstat-num c-blue" style="{{ $selisihHari == 0 ? 'font-size:1rem;' : '' }}">{{ $teksHariLalu }}</div>
                    <div class="ld-hstat-lbl">{{ $labelHariLalu }}</div>
                </div>
                <div class="ld-hstat">
                    <div class="ld-hstat-num c-green" style="font-size:1.1rem;">{{ $lowongan->tipe }}</div>
                    <div class="ld-hstat-lbl">Tipe Pekerjaan</div>
                </div>
                <div class="ld-hstat">
                    @if($lowongan->deadline)
                        @if($isDitutup)
                            <div class="ld-hstat-num c-red">0</div>
                            <div class="ld-hstat-lbl">Waktu Habis</div>
                        @else
                            <div class="ld-hstat-num c-amber" id="days-left">{{ $sisaHari }}</div>
                            <div class="ld-hstat-lbl">Hari Tersisa</div>
                        @endif
                    @else
                        <div class="ld-hstat-num c-muted">∞</div>
                        <div class="ld-hstat-lbl">Tanpa Deadline</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
{{-- ══════════════════════════════════════
     CONTENT
══════════════════════════════════════ --}}
<div class="ld-wrap">
    <div class="ld-layout">
        {{-- ── LEFT COLUMN ── --}}
        <div>
            {{-- Description card --}}
            <div class="ld-card ld-card-top sr" style="margin-bottom:18px;">
                <div class="ld-pad">
                    <div class="ld-sec-lbl">Deskripsi Pekerjaan</div>
                    <div class="ld-prose">{!! nl2br(e($lowongan->deskripsi)) !!}</div>
                </div>
                @if($lowongan->persyaratan)
                <div class="ld-div"></div>
                <div class="ld-pad">
                    <div class="ld-sec-lbl">Persyaratan</div>
                    <div class="ld-prose">{!! nl2br(e($lowongan->persyaratan)) !!}</div>
                </div>
                @endif
            </div>
            {{-- Tips card --}}
            <div class="ld-card sr d1" style="margin-bottom:18px;">
                <div class="ld-pad">
                    <div class="ld-sec-lbl">Tips Melamar</div>
                    <div class="ld-tips">
                        <div class="ld-tip">
                            <span class="ld-tip-icon">📄</span>
                            <div>
                                <div class="ld-tip-title">CV yang Relevan</div>
                                <div class="ld-tip-body">Sesuaikan CV dengan posisi ini, tonjolkan pengalaman yang paling relevan.</div>
                            </div>
                        </div>
                        <div class="ld-tip">
                            <span class="ld-tip-icon">✉️</span>
                            <div>
                                <div class="ld-tip-title">Cover Letter Personal</div>
                                <div class="ld-tip-body">Tulis cover letter singkat yang menunjukkan antusias dan nilai tambahmu.</div>
                            </div>
                        </div>
                        <div class="ld-tip">
                            <span class="ld-tip-icon">🔍</span>
                            <div>
                                <div class="ld-tip-title">Riset Perusahaan</div>
                                <div class="ld-tip-body">Pelajari profil dan kultur {{ $lowongan->perusahaan }} sebelum melamar.</div>
                            </div>
                        </div>
                        <div class="ld-tip">
                            <span class="ld-tip-icon">⏰</span>
                            <div>
                                <div class="ld-tip-title">Lamar Lebih Awal</div>
                                <div class="ld-tip-body">Jangan tunggu deadline — melamar lebih awal meningkatkan peluangmu.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Checklist card --}}
            <div class="ld-card sr d2" style="margin-bottom:18px;">
                <div class="ld-pad">
                    <div class="ld-sec-lbl">Checklist Persiapan</div>
                    <p style="font-size:13.5px;color:var(--muted);margin-bottom:0;line-height:1.6;">Centang item berikut untuk memastikan kamu siap melamar.</p>
                    <ul class="ld-checklist" id="ld-checklist">
                        @foreach([
                            'CV sudah diperbarui dan relevan dengan posisi ini',
                            'Foto profil formal dan profesional sudah disiapkan',
                            'Sudah membaca deskripsi & persyaratan dengan teliti',
                            'Portfolio atau karya sudah disiapkan (jika diperlukan)',
                            'Email profesional sudah aktif dan bisa diakses',
                        ] as $item)
                        <li class="ld-cl-item" onclick="ldToggle(this)">
                            <div class="ld-cl-box">
                                <svg class="ld-cl-icon" width="13" height="13" fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    <div class="ld-prog">
                        <div class="ld-prog-labels">
                            <span id="ld-prog-text">0 dari 5 selesai</span>
                            <span id="ld-prog-pct">0%</span>
                        </div>
                        <div class="ld-prog-track">
                            <div class="ld-prog-fill" id="ld-prog-fill" style="width:0%"></div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Share card --}}
            <div class="ld-card sr d3">
                <div class="ld-pad">
                    <div class="ld-sec-lbl">Bagikan Lowongan</div>
                    <p style="font-size:13.5px;color:var(--muted);margin-bottom:0;">Salin tautan ini dan bagikan ke teman atau grup kampus!</p>
                    <div class="ld-copy">
                        <span class="ld-copy-url" id="ld-url">{{ url('/lowongan/'.$lowongan->id) }}</span>
                        <button class="ld-copy-btn" id="ld-copy-btn" onclick="ldCopy()">Salin</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- ── SIDEBAR ── --}}
        <div class="ld-sidebar">
            {{-- Status card --}}
            <div class="ld-card ld-pad-sm sr">
                <div class="ld-info-list">
                    @if($lowongan->deadline)
                    <div class="ld-info-item">
                        <div class="ld-info-icon" style="background:rgba(239,68,68,.07);border-color:rgba(239,68,68,.14);">⏰</div>
                        <div>
                            <div class="ld-info-lbl">Deadline Pendaftaran</div>
                            <div class="ld-info-val">
                                @if(!$isDitutup)<span class="ld-pulse"></span>@endif
                                {{ $lowongan->deadline->format('d F Y') }}
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="ld-info-item">
                        <div class="ld-info-icon" style="background:rgba(37,99,235,.07);border-color:rgba(37,99,235,.14);">📅</div>
                        <div>
                            <div class="ld-info-lbl">Tanggal Diposting</div>
                            <div class="ld-info-val">{{ $lowongan->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="ld-info-item">
                        <div class="ld-info-icon" style="background:rgba(5,150,105,.07);border-color:rgba(5,150,105,.14);">👤</div>
                        <div>
                            <div class="ld-info-lbl">Diposting oleh</div>
                            <div class="ld-info-val">
                                <a href="/mahasiswa/{{ $lowongan->user->username ?? '' }}"
                                   style="color:var(--blue);text-decoration:none;transition:color .15s;"
                                   onmouseenter="this.style.color='var(--blue-d)'"
                                   onmouseleave="this.style.color='var(--blue)'">
                                    {{ $lowongan->user->name ?? 'Admin' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Countdown --}}
                @if($lowongan->deadline && !$isDitutup)
                <div class="ld-countdown">
                    <div class="ld-countdown-lbl">Sisa Waktu Pendaftaran</div>
                    <div class="ld-countdown-val" id="ld-countdown">Menghitung...</div>
                </div>
                @endif
                {{-- CTA --}}
                @if($lowongan->link_daftar)
                    @if(!$isDitutup)
                        <a href="{{ $lowongan->link_daftar }}" target="_blank" class="ld-btn-main">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            Lamar Pekerjaan Ini
                        </a>
                    @else
                        <div class="ld-btn-main disabled">Pendaftaran Ditutup</div>
                    @endif
                @endif
                <a href="https://wa.me/?text={{ urlencode($lowongan->judul.' di '.$lowongan->perusahaan.' - '.url('/lowongan/'.$lowongan->id)) }}"
                   target="_blank" class="ld-btn-wa">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Share ke WhatsApp
                </a>
                {{-- Status banner --}}
                <div class="ld-status {{ $isDitutup ? 'closed' : 'open' }}" style="margin-top:14px;">
                    <span class="ld-status-emoji">{{ $isDitutup ? '⛔' : '✅' }}</span>
                    <div>
                        <div class="ld-status-title">{{ $isDitutup ? 'Sudah Ditutup' : 'Masih Dibuka' }}</div>
                        <div class="ld-status-sub {{ $isDitutup ? 'closed-sub' : 'open-sub' }}">
                            {{ $isDitutup ? 'Batas waktu telah berlalu' : 'Kirimkan lamaranmu segera!' }}
                        </div>
                    </div>
                </div>
            </div>
            {{-- Skill badges --}}
            <div class="ld-card ld-pad-sm sr d1">
                <div class="ld-sec-lbl" style="margin-bottom:14px;">Skill Direkomendasikan</div>
                @php
                    $prodi = strtolower($lowongan->prodi ?? '');
                    $tipe  = strtolower($lowongan->tipe  ?? '');
                    $skills = str_contains($prodi,'informatika') || str_contains($prodi,'teknik') ? [
                        ['Komunikasi','sk-blue'],['Problem Solving','sk-violet'],
                        ['Teamwork','sk-green'],['Adaptif','sk-amber'],
                        ['Manajemen Waktu','sk-blue'],['Belajar Mandiri','sk-green'],
                    ] : [
                        ['Komunikasi','sk-blue'],['Teamwork','sk-green'],
                        ['Inisiatif','sk-violet'],['Disiplin','sk-amber'],
                        ['Manajemen Waktu','sk-blue'],['Tanggung Jawab','sk-green'],
                    ];
                    if(str_contains($tipe,'magang')) $skills[] = ['Mau Belajar','sk-amber'];
                @endphp
                <div class="ld-skills">
                    @foreach($skills as [$label, $cls])
                        <span class="ld-skill {{ $cls }}">{{ $label }}</span>
                    @endforeach
                </div>
            </div>
            {{-- Static tips sidebar --}}
            <div class="ld-card sr d2" style="padding:20px;background:linear-gradient(135deg,#06060c,#0d1220);">
                <div style="font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:12px;">Persiapan Wajib</div>
                @foreach([
                    ['📋','Simpan deskripsi lowongan untuk referensi'],
                    ['🔔','Set pengingat H-2 sebelum deadline'],
                    ['💼','Siapkan dokumen: KTM, transkrip, CV'],
                    ['📧','Pastikan email profesional aktif'],
                ] as [$ic, $txt])
                <div style="display:flex;align-items:flex-start;gap:9px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);">
                    <span style="font-size:13px;flex-shrink:0;margin-top:1px;">{{ $ic }}</span>
                    <span style="font-size:12px;color:rgba(255,255,255,.4);line-height:1.55;">{{ $txt }}</span>
                </div>
                @endforeach
            </div>
        </div>{{-- /sidebar --}}
    </div>{{-- /layout --}}
</div>{{-- /wrap --}}
</div>{{-- /ld-page --}}
<script>
(function(){
    'use strict';
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if(e.isIntersecting){ e.target.classList.add('on'); io.unobserve(e.target); }
        });
    }, { threshold:0.06, rootMargin:'0px 0px -20px 0px' });
    document.querySelectorAll('.ld-page .sr').forEach(el => io.observe(el));
    /* ── Countdown ── */
    @if($lowongan->deadline && !$isDitutup)
    (function(){
        const deadline = new Date("{{ $lowongan->deadline->toIso8601String() }}");
        function tick(){
            const diff = deadline - new Date();
            if(diff <= 0){
                document.getElementById('ld-countdown').textContent = 'Waktu Habis';
                const el = document.getElementById('days-left');
                if(el){ el.textContent='0'; el.className='ld-hstat-num c-red'; }
                return;
            }
            const d = Math.floor(diff/86400000);
            const h = String(Math.floor((diff%86400000)/3600000)).padStart(2,'0');
            const m = String(Math.floor((diff%3600000)/60000)).padStart(2,'0');
            document.getElementById('ld-countdown').textContent = `${d}h ${h}j ${m}m`;
            const el = document.getElementById('days-left');
            if(el && el.textContent !== String(d)) el.textContent = d;
        }
        tick(); setInterval(tick, 60000);
    })();
    @endif
    /* ── Checklist ── */
    window.ldToggle = function(el){
        el.classList.toggle('done');
        const items = document.querySelectorAll('#ld-checklist .ld-cl-item');
        const done  = document.querySelectorAll('#ld-checklist .ld-cl-item.done').length;
        const total = items.length;
        const pct   = Math.round(done/total*100);
        document.getElementById('ld-prog-text').textContent = `${done} dari ${total} selesai`;
        document.getElementById('ld-prog-pct').textContent  = `${pct}%`;
        document.getElementById('ld-prog-fill').style.width = `${pct}%`;
    };
    /* ── Copy link ── */
    window.ldCopy = function(){
        const url = document.getElementById('ld-url').textContent.trim();
        navigator.clipboard.writeText(url).then(()=>{
            const btn = document.getElementById('ld-copy-btn');
            btn.textContent = '✓ Tersalin!';
            btn.classList.add('copied');
            setTimeout(()=>{ btn.textContent='Salin'; btn.classList.remove('copied'); }, 2500);
        }).catch(()=>{});
    };
})();
</script>
</x-layouts>