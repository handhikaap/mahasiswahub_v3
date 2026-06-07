<x-layouts title="{{ $event->judul }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ══════════════════════════════════════════════════════════
   SCOPED TO .ed-page ONLY — navbar & footer tetap aman
══════════════════════════════════════════════════════════ */
.ed-page {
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
.ed-page *, .ed-page *::before, .ed-page *::after { box-sizing:border-box; }
/* ── Keyframes ── */
@keyframes ed-fadeUp  { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:none;} }
@keyframes ed-orbA    { 0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(50px,-35px) scale(1.08);} }
@keyframes ed-orbB    { 0%,100%{transform:translate(0,0);}50%{transform:translate(-40px,28px) scale(1.05);} }
@keyframes ed-scan    { 0%{top:-2%;}100%{top:103%;} }
@keyframes ed-blink   { 0%,100%{opacity:1;}50%{opacity:.2;} }
@keyframes ed-pulse   { 0%,100%{transform:scale(1);opacity:.5;}50%{transform:scale(1.7);opacity:0;} }
@keyframes ed-grad    { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes ed-hot     { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,0);}50%{box-shadow:0 0 0 5px rgba(239,68,68,0);} }
@keyframes ed-shimmer { 0%{transform:translateX(-100%);}100%{transform:translateX(200%);} }
.ed-page .au1 { animation:ed-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .04s both; }
.ed-page .au2 { animation:ed-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .12s both; }
.ed-page .au3 { animation:ed-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .20s both; }
.ed-page .au4 { animation:ed-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .28s both; }
.ed-page .au5 { animation:ed-fadeUp .72s cubic-bezier(0.16,1,0.3,1) .36s both; }
/* ── Scroll reveal ── */
.ed-page .sr { opacity:0;transform:translateY(18px);transition:opacity .6s var(--ease),transform .6s var(--ease); }
.ed-page .sr.on { opacity:1;transform:none; }
.ed-page .d1 { transition-delay:.06s!important; }
.ed-page .d2 { transition-delay:.12s!important; }
.ed-page .d3 { transition-delay:.18s!important; }
/* ── Layout ── */
.ed-page .ed-container { max-width:1180px;margin:0 auto;padding:0 24px; }
.ed-page .ed-wrap      { max-width:1180px;margin:0 auto;padding:0 24px 96px; }
@media(min-width:1024px){ .ed-page .ed-container,.ed-page .ed-wrap { padding-left:40px;padding-right:40px; } }
.ed-page .serif { font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400; }
.ed-page .grad-text {
    background:linear-gradient(135deg,#60a5fa 0%,#22d3ee 50%,#a78bfa 100%);
    background-size:200% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:ed-grad 6s ease infinite;
}
/* ══════════════════════════════════════
   HERO — Cinematic dark, full-width
══════════════════════════════════════ */
.ed-page .ed-hero {
    background:var(--hero-bg);
    position:relative;overflow:hidden;
    padding:56px 0 96px;
}
.ed-page .ed-hero-grid {
    position:absolute;inset:0;pointer-events:none;
    background-image:
        linear-gradient(rgba(255,255,255,.022) 1px,transparent 1px),
        linear-gradient(90deg,rgba(255,255,255,.022) 1px,transparent 1px);
    background-size:52px 52px;
    -webkit-mask-image:radial-gradient(ellipse 85% 70% at 50% 40%,black,transparent);
    mask-image:radial-gradient(ellipse 85% 70% at 50% 40%,black,transparent);
}
.ed-page .ed-orb {
    position:absolute;border-radius:50%;pointer-events:none;filter:blur(85px);
}
.ed-page .ed-orb-1 { width:640px;height:640px;top:-220px;left:-120px;background:radial-gradient(circle,rgba(37,99,235,.21),transparent 65%);animation:ed-orbA 24s ease-in-out infinite; }
.ed-page .ed-orb-2 { width:480px;height:480px;top:-80px;right:-100px;background:radial-gradient(circle,rgba(6,182,212,.14),transparent 65%);animation:ed-orbB 30s ease-in-out infinite; }
.ed-page .ed-orb-3 { width:360px;height:360px;bottom:-80px;left:38%;background:radial-gradient(circle,rgba(124,58,237,.11),transparent 65%);animation:ed-orbA 20s ease-in-out 5s infinite; }
.ed-page .ed-scan {
    position:absolute;left:0;right:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(96,165,250,.45) 25%,rgba(34,211,238,.7) 50%,rgba(96,165,250,.45) 75%,transparent);
    animation:ed-scan 9s linear infinite;pointer-events:none;z-index:2;
}
.ed-page .ed-noise {
    position:absolute;inset:0;opacity:.018;pointer-events:none;
    background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size:180px 180px;
}
.ed-page .ed-hero-fade {
    position:absolute;bottom:0;left:0;right:0;height:130px;
    background:linear-gradient(to bottom,transparent,var(--bg));
    z-index:5;pointer-events:none;
}
.ed-page .ed-hero-inner { position:relative;z-index:10; }
/* Back link */
.ed-page .ed-back {
    display:inline-flex;align-items:center;gap:7px;
    font-size:12.5px;font-weight:600;color:rgba(255,255,255,.38);
    text-decoration:none;padding:6px 14px;border-radius:99px;
    border:1px solid rgba(255,255,255,.09);background:rgba(255,255,255,.04);
    transition:all .22s;margin-bottom:32px;
}
.ed-page .ed-back:hover { color:rgba(255,255,255,.7);background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15); }
.ed-page .ed-back svg   { transition:transform .22s var(--ease-b); }
.ed-page .ed-back:hover svg { transform:translateX(-3px); }
/* Eyebrow badge */
.ed-page .ed-eyebrow {
    display:inline-flex;align-items:center;gap:8px;
    font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
    color:rgba(255,255,255,.45);padding:6px 14px;border-radius:99px;
    background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.10);
    margin-bottom:20px;
}
.ed-page .ed-eyebrow-dot {
    width:6px;height:6px;border-radius:50%;
    background:#22d3ee;box-shadow:0 0 8px rgba(34,211,238,.9);
    animation:ed-blink 2.2s ease-in-out infinite;position:relative;
}
.ed-page .ed-eyebrow-dot::before {
    content:'';position:absolute;inset:-4px;border-radius:50%;
    border:1px solid rgba(34,211,238,.3);animation:ed-pulse 2.2s ease-out infinite;
}
/* Hero title */
.ed-page .ed-hero-title {
    font-size:clamp(2rem,4.5vw,3.4rem);
    font-weight:800;letter-spacing:-.045em;line-height:1.08;
    color:#fff;margin-bottom:20px;
}
/* Status pills */
.ed-page .ed-status-row { display:flex;gap:8px;flex-wrap:wrap;margin-bottom:28px; }
.ed-page .ed-pill {
    display:inline-flex;align-items:center;gap:6px;
    padding:6px 14px;border-radius:99px;
    font-size:11.5px;font-weight:700;letter-spacing:.02em;
    border:1px solid;
}
.ed-page .ed-pill-tipe { background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);color:rgba(255,255,255,.7); }
.ed-page .ed-pill-hot  { background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.3);color:#fca5a5; }
.ed-page .ed-pill-live { background:rgba(16,185,129,.1);border-color:rgba(16,185,129,.25);color:#6ee7b7; }
.ed-page .ed-pill-done { background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.08);color:rgba(255,255,255,.3); }
/* Hero meta row */
.ed-page .ed-hero-meta {
    display:flex;flex-wrap:wrap;gap:16px 28px;
    padding:20px 24px;border-radius:var(--r-xl);
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
}
.ed-page .ed-hero-meta-item { display:flex;align-items:center;gap:9px;min-width:0; }
.ed-page .ed-hero-meta-icon {
    width:32px;height:32px;border-radius:9px;
    background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.09);
    display:flex;align-items:center;justify-content:center;
    font-size:14px;flex-shrink:0;
}
.ed-page .ed-hero-meta-lbl { font-size:10px;color:rgba(255,255,255,.3);font-weight:600;letter-spacing:.04em;text-transform:uppercase;line-height:1;margin-bottom:3px; }
.ed-page .ed-hero-meta-val { font-size:13px;color:rgba(255,255,255,.75);font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px; }
/* ══════════════════════════════════════
   MAIN LAYOUT — body content
══════════════════════════════════════ */
.ed-page .ed-layout {
    display:grid;
    grid-template-columns:1fr;
    gap:24px;
    margin-top:-52px; /* pull up into hero fade */
    position:relative;z-index:20;
}
@media(min-width:1024px){ .ed-page .ed-layout { grid-template-columns:1fr 340px; gap:28px; } }
/* ── Surface / Card base ── */
.ed-page .ed-card {
    background:var(--surface);border:1.5px solid var(--border);
    border-radius:var(--r-2xl);box-shadow:var(--sh-sm);
    position:relative;overflow:hidden;
}
.ed-page .ed-card-topline::before {
    content:'';position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    background-size:200% auto;animation:ed-grad 4s linear infinite;
}
/* ── Poster / Placeholder ── */
.ed-page .ed-poster-wrap {
    width:100%;height:0;padding-bottom:50%;
    position:relative;overflow:hidden;
    border-radius:var(--r-2xl) var(--r-2xl) 0 0;
}
.ed-page .ed-poster-img {
    position:absolute;inset:0;width:100%;height:100%;
    object-fit:cover;
    transition:transform .7s var(--ease);
}
.ed-page .ed-poster-wrap:hover .ed-poster-img { transform:scale(1.04); }
.ed-page .ed-poster-overlay {
    position:absolute;inset:0;
    background:linear-gradient(to bottom,transparent 50%,rgba(6,6,12,.55) 100%);
}
.ed-page .ed-poster-badge {
    position:absolute;top:16px;left:16px;
    display:inline-flex;align-items:center;gap:6px;
    padding:5px 13px;border-radius:99px;
    font-size:11px;font-weight:700;letter-spacing:.03em;
    background:rgba(255,255,255,.92);backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.6);color:var(--ink-2);
    box-shadow:var(--sh-sm);
}
.ed-page .ed-poster-urgent {
    position:absolute;top:16px;right:16px;
    padding:5px 13px;border-radius:99px;
    font-size:11px;font-weight:700;letter-spacing:.03em;
    background:#ef4444;color:#fff;
    box-shadow:0 2px 10px rgba(239,68,68,.4);
    animation:ed-hot 2s ease-in-out infinite;
}
/* Placeholder styles per tipe */
.ed-page .ed-placeholder {
    position:absolute;inset:0;
    display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;
}
.ed-page .tipe-seminar  .ed-placeholder { background:linear-gradient(135deg,#eff6ff,#dbeafe,#e0f2fe); }
.ed-page .tipe-webinar  .ed-placeholder { background:linear-gradient(135deg,#f0fdf4,#dcfce7,#ecfeff); }
.ed-page .tipe-lomba    .ed-placeholder { background:linear-gradient(135deg,#fff7ed,#fed7aa,#fef3c7); }
.ed-page .tipe-workshop .ed-placeholder { background:linear-gradient(135deg,#fdf4ff,#f3e8ff,#ede9fe); }
.ed-page .tipe-pameran  .ed-placeholder { background:linear-gradient(135deg,#fefce8,#fef08a,#fef9c3); }
.ed-page .tipe-lainnya  .ed-placeholder { background:linear-gradient(135deg,#f8fafc,#f1f5f9,#e2e8f0); }
.ed-page .ed-ph-icon {
    width:72px;height:72px;border-radius:20px;
    background:rgba(255,255,255,.75);box-shadow:var(--sh-md);
    display:flex;align-items:center;justify-content:center;font-size:2.2rem;
}
.ed-page .ed-ph-label { font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted); }
/* ── Content area ── */
.ed-page .ed-content { padding:32px 36px 36px; }
@media(max-width:640px){ .ed-page .ed-content { padding:24px 20px 28px; } }
.ed-page .ed-section-label {
    font-size:10.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
    color:var(--blue);display:flex;align-items:center;gap:7px;
    margin-bottom:18px;
}
.ed-page .ed-section-label::before { content:'';display:block;width:3px;height:14px;background:linear-gradient(to bottom,var(--blue),var(--cyan));border-radius:99px; }
.ed-page .ed-prose {
    font-size:14.5px;color:var(--muted);line-height:1.82;
    letter-spacing:-.005em;
}
.ed-page .ed-prose p { margin-bottom:1em; }
.ed-page .ed-prose p:last-child { margin-bottom:0; }
/* Divider */
.ed-page .ed-divider { height:1px;background:linear-gradient(90deg,transparent,var(--border-2),transparent);border:none;margin:28px 0; }
/* ── Sidebar ── */
.ed-page .ed-sidebar { display:flex;flex-direction:column;gap:18px; }
/* Detail info card */
.ed-page .ed-info-card { padding:26px 24px; }
.ed-page .ed-info-title {
    font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
    color:var(--muted);margin-bottom:18px;display:flex;align-items:center;gap:7px;
}
.ed-page .ed-info-list { display:flex;flex-direction:column;gap:0; }
.ed-page .ed-info-item {
    display:flex;align-items:flex-start;gap:12px;
    padding:12px 0;border-bottom:1px solid var(--border);
}
.ed-page .ed-info-item:last-child { border-bottom:none;padding-bottom:0; }
.ed-page .ed-info-icon {
    width:36px;height:36px;border-radius:11px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;font-size:16px;
    border:1px solid var(--border);transition:transform .3s var(--ease-b);
}
.ed-page .ed-info-item:hover .ed-info-icon { transform:scale(1.1) rotate(-4deg); }
.ed-page .ed-info-lbl { font-size:10.5px;color:var(--faint);font-weight:600;letter-spacing:.03em;margin-bottom:3px; }
.ed-page .ed-info-val { font-size:13.5px;font-weight:600;color:var(--ink-2);line-height:1.4; }
.ed-page .ed-info-sub { font-size:11.5px;color:var(--muted);margin-top:2px; }
/* CTA Buttons */
.ed-page .ed-cta-group { display:flex;flex-direction:column;gap:8px;margin-top:20px; }
.ed-page .ed-btn-register {
    display:flex;align-items:center;justify-content:center;gap:8px;
    background:linear-gradient(135deg,var(--blue-d),var(--blue));
    color:#fff;font-size:13.5px;font-weight:700;
    padding:13px 20px;border-radius:var(--r-lg);
    text-decoration:none;border:none;cursor:pointer;
    box-shadow:0 1px 3px rgba(37,99,235,.2),0 6px 20px rgba(37,99,235,.25),inset 0 1px 0 rgba(255,255,255,.14);
    transition:all .3s var(--ease);position:relative;overflow:hidden;
}
.ed-page .ed-btn-register::after {
    content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
    transition:left .5s var(--ease);
}
.ed-page .ed-btn-register:hover { transform:translateY(-2px);box-shadow:0 2px 8px rgba(37,99,235,.25),0 12px 32px rgba(37,99,235,.35); }
.ed-page .ed-btn-register:hover::after { left:150%; }
.ed-page .ed-btn-wa {
    display:flex;align-items:center;justify-content:center;gap:8px;
    background:#16a34a;color:#fff;
    font-size:13px;font-weight:700;
    padding:11px 20px;border-radius:var(--r-lg);
    text-decoration:none;
    box-shadow:0 4px 14px rgba(22,163,74,.2);
    transition:all .25s var(--ease);
}
.ed-page .ed-btn-wa:hover { transform:translateY(-2px);background:#15803d;box-shadow:0 6px 20px rgba(22,163,74,.3); }
/* ── Other Events card ── */
.ed-page .ed-others-card { padding:22px; }
.ed-page .ed-others-title { font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:14px; }
.ed-page .ed-other-item {
    display:flex;align-items:center;gap:11px;
    padding:9px 10px;border-radius:var(--r-md);
    text-decoration:none;
    transition:background .2s,transform .25s var(--ease-b);
    margin:-2px -6px;
}
.ed-page .ed-other-item:hover { background:var(--bg);transform:translateX(4px); }
.ed-page .ed-other-thumb {
    width:42px;height:42px;border-radius:12px;
    overflow:hidden;flex-shrink:0;
    background:var(--bg-2);border:1px solid var(--border);
    display:flex;align-items:center;justify-content:center;font-size:1.2rem;
}
.ed-page .ed-other-thumb img { width:100%;height:100%;object-fit:cover; }
.ed-page .ed-other-title { font-size:12.5px;font-weight:700;color:var(--ink-2);line-height:1.35;margin-bottom:2px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .15s; }
.ed-page .ed-other-item:hover .ed-other-title { color:var(--blue); }
.ed-page .ed-other-date { font-size:11px;color:var(--faint);font-weight:500; }
.ed-page .ed-other-arrow {
    margin-left:auto;flex-shrink:0;
    width:26px;height:26px;border-radius:8px;
    background:var(--bg-2);border:1px solid var(--border);
    display:flex;align-items:center;justify-content:center;
    color:var(--faint);transition:all .25s var(--ease-b);
}
.ed-page .ed-other-item:hover .ed-other-arrow { background:var(--blue);border-color:var(--blue);color:#fff;transform:translateX(2px) translateY(-1px); }
/* ── Breadcrumb progress ── */
.ed-page .ed-progress-bar {
    height:3px;background:var(--bg-2);border-radius:99px;
    overflow:hidden;margin-bottom:6px;
}
.ed-page .ed-progress-fill {
    height:100%;border-radius:99px;
    background:linear-gradient(90deg,var(--blue),var(--cyan));
    transition:width 1.2s var(--ease);
}
@media(max-width:640px){
    .ed-page .ed-hero { padding:44px 0 80px; }
    .ed-page .ed-hero-title { font-size:1.9rem; }
    .ed-page .ed-hero-meta { gap:12px 20px;padding:14px 16px; }
    .ed-page .ed-hero-meta-val { max-width:130px; }
}
</style>
<div class="ed-page">
{{-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ --}}
<section class="ed-hero">
    <div class="ed-hero-grid"></div>
    <div class="ed-orb ed-orb-1"></div>
    <div class="ed-orb ed-orb-2"></div>
    <div class="ed-orb ed-orb-3"></div>
    <div class="ed-scan"></div>
    <div class="ed-noise"></div>
    <div class="ed-hero-fade"></div>
    <div class="ed-container ed-hero-inner">
        {{-- Back --}}
        <div class="au1">
            <a href="/event" class="ed-back">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
                Kembali ke Event
            </a>
        </div>
        {{-- Eyebrow --}}
        <div class="au2">
            <div class="ed-eyebrow">
                <span class="ed-eyebrow-dot"></span>
                Event Kampus · {{ $event->tipe }}
            </div>
        </div>
        {{-- Title --}}
        <div class="au3">
            <h1 class="ed-hero-title">{{ $event->judul }}</h1>
        </div>
        {{-- Status pills --}}
        @php $daysLeft = (int) now()->diffInDays($event->tanggal_mulai, false); @endphp
        <div class="ed-status-row au4">
            <span class="ed-pill ed-pill-tipe">{{ $event->tipe_icon }} {{ $event->tipe }}</span>
            @if($daysLeft > 0)
                <span class="ed-pill ed-pill-hot">⏰ {{ $daysLeft }} hari lagi</span>
            @elseif($daysLeft === 0)
                <span class="ed-pill ed-pill-live">🔴 Berlangsung Hari Ini!</span>
            @else
                <span class="ed-pill ed-pill-done">✓ Sudah Selesai</span>
            @endif
        </div>
        {{-- Meta strip --}}
        <div class="ed-hero-meta au5">
            <div class="ed-hero-meta-item">
                <div class="ed-hero-meta-icon">📅</div>
                <div>
                    <div class="ed-hero-meta-lbl">Tanggal</div>
                    <div class="ed-hero-meta-val">{{ $event->tanggal_mulai->translatedFormat('d F Y') }}</div>
                </div>
            </div>
            <div class="ed-hero-meta-item">
                <div class="ed-hero-meta-icon">🕐</div>
                <div>
                    <div class="ed-hero-meta-lbl">Waktu</div>
                    <div class="ed-hero-meta-val">{{ $event->tanggal_mulai->format('H:i') }} WIB</div>
                </div>
            </div>
            @if($event->lokasi)
            <div class="ed-hero-meta-item">
                <div class="ed-hero-meta-icon">📍</div>
                <div>
                    <div class="ed-hero-meta-lbl">Lokasi</div>
                    <div class="ed-hero-meta-val">{{ $event->lokasi }}</div>
                </div>
            </div>
            @endif
            @if($event->penyelenggara)
            <div class="ed-hero-meta-item">
                <div class="ed-hero-meta-icon">🏛️</div>
                <div>
                    <div class="ed-hero-meta-lbl">Penyelenggara</div>
                    <div class="ed-hero-meta-val">{{ $event->penyelenggara }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
{{-- ══════════════════════════════════════
     CONTENT BODY
══════════════════════════════════════ --}}
<div class="ed-wrap">
    <div class="ed-layout">
        {{-- ── LEFT: Main Content ── --}}
        <div>
            {{-- Poster card --}}
            <div class="ed-card sr" style="margin-bottom:20px;">
                @php $tipeSlug = strtolower($event->tipe ?? 'lainnya'); @endphp
                <div class="ed-poster-wrap tipe-{{ $tipeSlug }}">
                    @if($event->poster)
                        <img src="{{ asset($event->poster) }}" class="ed-poster-img" alt="{{ $event->judul }}">
                        <div class="ed-poster-overlay"></div>
                    @else
                        <div class="ed-placeholder">
                            <div class="ed-ph-icon">{{ $event->tipe_icon }}</div>
                            <span class="ed-ph-label">{{ $event->tipe }}</span>
                        </div>
                    @endif
                    <div class="ed-poster-badge">{{ $event->tipe_icon }} {{ $event->tipe }}</div>
                    @if($daysLeft >= 0 && $daysLeft <= 7)
                    <div class="ed-poster-urgent">{{ $daysLeft === 0 ? '🔴 Hari ini' : $daysLeft.' hari lagi' }}</div>
                    @endif
                </div>
            </div>
            {{-- Description card --}}
            <div class="ed-card ed-card-topline sr d1">
                <div class="ed-content">
                    <div class="ed-section-label">Tentang Event</div>
                    <div class="ed-prose">
                        {!! nl2br(e($event->deskripsi)) !!}
                    </div>
                </div>
            </div>
            {{-- Timeline / highlights — static enrichment --}}
            <div class="ed-card sr d2" style="margin-top:20px;">
                <div class="ed-content">
                    <div class="ed-section-label">Yang Perlu Kamu Tahu</div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;">
                        @foreach([
                            ['🎯','Tujuan','Memperluas wawasan dan jaringan mahasiswa'],
                            ['📜','Sertifikat','Tersedia bagi peserta yang hadir hingga selesai'],
                            ['🆓','Biaya','Lihat detail di halaman pendaftaran resmi'],
                            ['👥','Peserta','Terbuka untuk seluruh mahasiswa aktif'],
                        ] as [$icon, $label, $desc])
                        <div style="
                            padding:16px;border-radius:16px;
                            background:var(--bg);border:1px solid var(--border);
                            transition:all .28s var(--ease);cursor:default;
                        "
                        onmouseenter="this.style.background='#fff';this.style.borderColor='rgba(37,99,235,.12)';this.style.boxShadow='var(--sh-md)';this.style.transform='translateY(-3px)'"
                        onmouseleave="this.style.background='var(--bg)';this.style.borderColor='var(--border)';this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size:1.4rem;margin-bottom:8px;">{{ $icon }}</div>
                            <div style="font-size:11.5px;font-weight:700;color:var(--ink-2);margin-bottom:4px;letter-spacing:-.01em;">{{ $label }}</div>
                            <div style="font-size:11.5px;color:var(--muted);line-height:1.55;">{{ $desc }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        {{-- ── RIGHT: Sidebar ── --}}
        <div class="ed-sidebar">
            {{-- Detail Info card --}}
            <div class="ed-card ed-info-card sr">
                <div class="ed-info-title">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    Detail Event
                </div>
                <div class="ed-info-list">
                    <div class="ed-info-item">
                        <div class="ed-info-icon" style="background:rgba(37,99,235,.07);border-color:rgba(37,99,235,.12);">📅</div>
                        <div>
                            <div class="ed-info-lbl">Tanggal Mulai</div>
                            <div class="ed-info-val">{{ $event->tanggal_mulai->translatedFormat('l, d F Y') }}</div>
                            <div class="ed-info-sub">{{ $event->tanggal_mulai->format('H:i') }} WIB</div>
                        </div>
                    </div>
                    @if($event->tanggal_selesai)
                    <div class="ed-info-item">
                        <div class="ed-info-icon" style="background:rgba(5,150,105,.07);border-color:rgba(5,150,105,.12);">🏁</div>
                        <div>
                            <div class="ed-info-lbl">Tanggal Selesai</div>
                            <div class="ed-info-val">{{ $event->tanggal_selesai->translatedFormat('l, d F Y') }}</div>
                            <div class="ed-info-sub">{{ $event->tanggal_selesai->format('H:i') }} WIB</div>
                        </div>
                    </div>
                    @endif
                    @if($event->lokasi)
                    <div class="ed-info-item">
                        <div class="ed-info-icon" style="background:rgba(16,185,129,.07);border-color:rgba(16,185,129,.12);">📍</div>
                        <div>
                            <div class="ed-info-lbl">Lokasi</div>
                            <div class="ed-info-val">{{ $event->lokasi }}</div>
                        </div>
                    </div>
                    @endif
                    @if($event->penyelenggara)
                    <div class="ed-info-item">
                        <div class="ed-info-icon" style="background:rgba(124,58,237,.07);border-color:rgba(124,58,237,.12);">🏛️</div>
                        <div>
                            <div class="ed-info-lbl">Penyelenggara</div>
                            <div class="ed-info-val">{{ $event->penyelenggara }}</div>
                        </div>
                    </div>
                    @endif
                    <div class="ed-info-item">
                        <div class="ed-info-icon" style="background:rgba(0,0,0,.04);border-color:var(--border);">👤</div>
                        <div>
                            <div class="ed-info-lbl">Diposting oleh</div>
                            <a href="/mahasiswa/{{ $event->user->username }}"
                               style="font-size:13.5px;font-weight:700;color:var(--blue);text-decoration:none;transition:color .15s;"
                               onmouseenter="this.style.color='var(--blue-d)'"
                               onmouseleave="this.style.color='var(--blue)'">
                                {{ $event->user->name }}
                            </a>
                        </div>
                    </div>
                </div>
                {{-- CTA group --}}
                <div class="ed-cta-group">
                    @if($event->link_daftar && $event->isUpcoming())
                    <a href="{{ $event->link_daftar }}" target="_blank" class="ed-btn-register">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                        Daftar Sekarang
                    </a>
                    @endif
                    <a href="https://wa.me/?text={{ urlencode($event->judul.' – '.url('/event/'.$event->id)) }}"
                       target="_blank" class="ed-btn-wa">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Share ke WhatsApp
                    </a>
                </div>
            </div>
            {{-- Other events --}}
            @php
                $others = \App\Models\Event::where('is_published', true)
                    ->where('id', '!=', $event->id)
                    ->where('tanggal_mulai', '>=', now())
                    ->orderBy('tanggal_mulai')
                    ->take(4)->get();
            @endphp
            @if($others->count() > 0)
            <div class="ed-card ed-others-card sr d1">
                <div class="ed-others-title">Event Lainnya</div>
                <div style="display:flex;flex-direction:column;gap:2px;">
                    @foreach($others as $o)
                    <a href="/event/{{ $o->id }}" class="ed-other-item">
                        <div class="ed-other-thumb">
                            @if($o->poster)
                                <img src="{{ asset($o->poster) }}" alt="">
                            @else
                                {{ $o->tipe_icon }}
                            @endif
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div class="ed-other-title">{{ $o->judul }}</div>
                            <div class="ed-other-date">{{ $o->tanggal_mulai->format('d M Y') }} · {{ $o->tipe }}</div>
                        </div>
                        <div class="ed-other-arrow">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
            {{-- Countdown / tips static card --}}
            <div class="ed-card sr d2" style="padding:22px;background:linear-gradient(135deg,#06060c,#0d1220);">
                <div style="font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.35);margin-bottom:14px;">Tips Persiapan</div>
                @foreach([
                    ['✅','Siapkan dokumen pendukung (KTM, CV)'],
                    ['🔔','Set reminder H-1 sebelum event'],
                    ['📝','Catat pertanyaan yang ingin ditanyakan'],
                    ['👗','Kenali dress code penyelenggara'],
                ] as [$ic, $tip])
                <div style="display:flex;align-items:flex-start;gap:9px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);">
                    <span style="font-size:14px;flex-shrink:0;margin-top:1px;">{{ $ic }}</span>
                    <span style="font-size:12px;color:rgba(255,255,255,.45);line-height:1.55;">{{ $tip }}</span>
                </div>
                @endforeach
            </div>
        </div>{{-- /sidebar --}}
    </div>{{-- /ed-layout --}}
</div>{{-- /ed-wrap --}}
</div>{{-- /ed-page --}}
<script>
(function(){
    'use strict';
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if(e.isIntersecting){ e.target.classList.add('on'); io.unobserve(e.target); }
        });
    }, { threshold:0.06, rootMargin:'0px 0px -20px 0px' });
    document.querySelectorAll('.ed-page .sr').forEach(el => io.observe(el));
})();
</script>
</x-layouts>