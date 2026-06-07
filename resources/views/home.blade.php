<x-layouts title="Beranda · MahasiswaHub">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');

/* ══════════════════════════════════════════════════════════
   SCOPED TO .hp — tidak menyentuh body/html/navbar/footer
══════════════════════════════════════════════════════════ */
.hp {
    --bg:      #f5f6fa;
    --bg-2:    #eef0f8;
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
    --amber:   #d97706;
    --rose:    #e11d48;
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
    overflow-x:hidden;
}

@keyframes hp-fadeUp  { from{opacity:0;transform:translateY(22px);}to{opacity:1;transform:none;} }
@keyframes hp-orbA    { 0%,100%{transform:translate(0,0) scale(1);}33%{transform:translate(40px,-28px) scale(1.07);}66%{transform:translate(-25px,18px) scale(.96);} }
@keyframes hp-orbB    { 0%,100%{transform:translate(0,0);}40%{transform:translate(-30px,22px) scale(1.05);}70%{transform:translate(24px,-18px) scale(.96);} }
@keyframes hp-scan    { 0%{top:-2%;}100%{top:103%;} }
@keyframes hp-grad    { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes hp-pulse   { 0%,100%{transform:scale(1);opacity:.5;}50%{transform:scale(1.8);opacity:0;} }
@keyframes hp-ring    { 0%{box-shadow:0 0 0 0 rgba(52,211,153,.65);}70%{box-shadow:0 0 0 7px rgba(52,211,153,0);}100%{box-shadow:0 0 0 0 rgba(52,211,153,0);} }
@keyframes hp-float   { 0%,100%{transform:translateY(0);}50%{transform:translateY(-8px);} }
@keyframes hp-ticker  { 0%{transform:translateX(0);}100%{transform:translateX(-50%);} }

.hp .a1 { animation:hp-fadeUp .78s var(--ease) .05s both; }
.hp .a2 { animation:hp-fadeUp .78s var(--ease) .14s both; }
.hp .a3 { animation:hp-fadeUp .78s var(--ease) .23s both; }
.hp .a4 { animation:hp-fadeUp .78s var(--ease) .32s both; }
.hp .a5 { animation:hp-fadeUp .78s var(--ease) .41s both; }

.hp .sr { opacity:0;transform:translateY(20px);transition:opacity .65s var(--ease),transform .65s var(--ease); }
.hp .sr.on { opacity:1;transform:none; }

.hp .mw { max-width:1200px;margin:0 auto;padding:0 24px; }
@media(min-width:1024px){ .hp .mw { padding:0 40px; } }

.hp .grad-text {
    background:linear-gradient(135deg,#60a5fa 0%,#22d3ee 45%,#a78bfa 100%);
    background-size:200% auto;
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
    animation:hp-grad 5s ease infinite;
}
.hp .grad-text-dark {
    background:linear-gradient(135deg,var(--blue) 0%,var(--cyan) 50%,var(--violet) 100%);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.hp .serif { font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400; }

.hp .lbl {
    display:inline-flex;align-items:center;gap:7px;
    font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
    color:var(--blue);padding:5px 14px;border-radius:99px;
    background:rgba(37,99,235,.07);border:1px solid rgba(37,99,235,.13);
}
.hp .lbl-dark {
    display:inline-flex;align-items:center;gap:7px;
    font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
    color:rgba(255,255,255,.45);padding:5px 14px;border-radius:99px;
    background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.11);
}

.hp .btn {
    display:inline-flex;align-items:center;gap:7px;
    font-size:13.5px;font-weight:700;padding:10px 22px;
    border-radius:99px;text-decoration:none;font-family:'Inter',sans-serif;
    transition:all .3s var(--ease);white-space:nowrap;cursor:pointer;border:none;
}
.hp .btn-p {
    background:linear-gradient(135deg,var(--blue-d),var(--blue));color:#fff;
    box-shadow:0 1px 3px rgba(37,99,235,.2),0 6px 20px rgba(37,99,235,.25),inset 0 1px 0 rgba(255,255,255,.14);
    position:relative;overflow:hidden;
}
.hp .btn-p::after { content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transition:left .5s var(--ease); }
.hp .btn-p:hover  { transform:translateY(-2px);box-shadow:0 2px 8px rgba(37,99,235,.25),0 14px 32px rgba(37,99,235,.35); }
.hp .btn-p:hover::after { left:150%; }
.hp .btn-g { background:rgba(255,255,255,.07);color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(8px); }
.hp .btn-g:hover { background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.28);transform:translateY(-2px); }
.hp .btn-o { background:var(--surface);color:var(--ink);border:1.5px solid var(--border-2);box-shadow:var(--sh-xs); }
.hp .btn-o:hover { border-color:rgba(37,99,235,.25);color:var(--blue);transform:translateY(-2px);box-shadow:var(--sh-md); }

.hp .link-arr { display:inline-flex;align-items:center;gap:6px;font-size:13.5px;font-weight:700;color:var(--blue);text-decoration:none;transition:gap .2s; }
.hp .link-arr:hover { gap:11px; }
.hp .div-grad { height:1px;background:linear-gradient(90deg,transparent,var(--border-2),transparent);border:none; }

/* HERO */
.hp .hero { background:var(--hero-bg);position:relative;overflow:hidden;padding:72px 0 72px; }
.hp .hero-grid {
    position:absolute;inset:0;pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
    background-size:54px 54px;
    -webkit-mask-image:radial-gradient(ellipse 90% 75% at 50% 40%,black,transparent);
    mask-image:radial-gradient(ellipse 90% 75% at 50% 40%,black,transparent);
}
.hp .orb { position:absolute;border-radius:50%;pointer-events:none;filter:blur(85px); }
.hp .orb-1 { width:680px;height:680px;top:-240px;left:-140px;background:radial-gradient(circle,rgba(37,99,235,.25),transparent 65%);animation:hp-orbA 20s ease-in-out infinite; }
.hp .orb-2 { width:500px;height:500px;top:-100px;right:-120px;background:radial-gradient(circle,rgba(124,58,237,.22),transparent 65%);animation:hp-orbB 26s ease-in-out infinite; }
.hp .orb-3 { width:420px;height:420px;bottom:-60px;left:35%;background:radial-gradient(circle,rgba(6,182,212,.18),transparent 65%);animation:hp-orbA 30s ease-in-out 6s infinite; }
.hp .scan  { position:absolute;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(96,165,250,.5) 25%,rgba(34,211,238,.75) 50%,rgba(96,165,250,.5) 75%,transparent);animation:hp-scan 8s linear infinite;pointer-events:none;z-index:2; }
.hp .noise { position:absolute;inset:0;opacity:.017;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:180px 180px; }
.hp .hero-inner { position:relative;z-index:10;text-align:center; }
.hp .hero-badge { display:inline-flex;align-items:center;gap:9px;font-size:12px;font-weight:600;letter-spacing:.03em;color:rgba(255,255,255,.5);padding:7px 18px;border-radius:99px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.1);margin-bottom:28px; }
.hp .live-dot { width:8px;height:8px;border-radius:50%;background:#34d399;box-shadow:0 0 8px rgba(52,211,153,.9);animation:hp-ring 2.5s ease-out infinite;position:relative; }
.hp .live-dot::after { content:'';position:absolute;inset:-3px;border-radius:50%;border:1px solid rgba(52,211,153,.35);animation:hp-pulse 2.5s ease-out infinite; }
.hp .hero-h1 { font-size:clamp(2.4rem,6vw,4.8rem);font-weight:800;letter-spacing:-.048em;line-height:1.04;color:#fff;margin-bottom:20px; }
.hp .hero-lead { font-size:clamp(.95rem,1.5vw,1.08rem);color:rgba(255,255,255,.42);line-height:1.78;max-width:520px;margin:0 auto 36px; }
.hp .hero-cta  { display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:44px; }
.hp .trust-row { display:flex;align-items:center;justify-content:center;gap:24px;flex-wrap:wrap;color:rgba(255,255,255,.38);font-size:12.5px; }
.hp .trust-row .sep { width:1px;height:18px;background:rgba(255,255,255,.12); }
.hp .avatars { display:flex; }
.hp .avatars div { width:32px;height:32px;border-radius:50%;border:2px solid var(--hero-bg);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff; }
.hp .avatars div:first-child { margin-left:0; }
.hp .avatars div + div { margin-left:-8px; }

/* TICKER */
.hp .ticker-wrap { background:rgba(255,255,255,.04);border-top:1px solid rgba(255,255,255,.06);border-bottom:1px solid rgba(255,255,255,.06);padding:12px 0;overflow:hidden; }
.hp .ticker-inner { display:flex;white-space:nowrap;animation:hp-ticker 28s linear infinite; }
.hp .ticker-item { display:inline-flex;align-items:center;gap:10px;padding:0 28px;font-size:12px;font-weight:600;color:rgba(255,255,255,.3);letter-spacing:.04em;text-transform:uppercase; }
.hp .ticker-dot  { width:4px;height:4px;border-radius:50%;background:rgba(255,255,255,.18); }

/* STATS */
.hp .stats-wrap { background:var(--hero-bg);padding-bottom:56px; }
.hp .stats-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:14px;padding:0 24px;max-width:1200px;margin:0 auto;padding-top:40px; }
@media(min-width:768px)  { .hp .stats-grid { grid-template-columns:repeat(4,1fr); } }
@media(min-width:1024px) { .hp .stats-grid { padding:40px 40px 0; } }
.hp .stat-card { background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:var(--r-2xl);padding:22px 20px 20px;position:relative;overflow:hidden;transition:transform .4s var(--ease-b),box-shadow .35s,border-color .2s; }
.hp .stat-card::after { content:'';position:absolute;top:0;left:0;right:0;height:2.5px;border-radius:99px 99px 0 0;background:var(--sc-accent); }
.hp .stat-card:hover { transform:translateY(-6px) scale(1.02);background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15); }
.hp .sc-icon { width:44px;height:44px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:14px;border:1px solid rgba(255,255,255,.08); }
.hp .sc-num  { font-size:2.4rem;font-weight:900;letter-spacing:-.04em;line-height:1;color:var(--sc-accent); }
.hp .sc-lbl  { font-size:12px;font-weight:500;color:rgba(255,255,255,.4);margin-top:6px; }

/* SECTION */
.hp .section { padding:80px 0; }
.hp .section-head { display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:36px;flex-wrap:wrap; }
.hp .sh-h2 { margin-top:14px;font-size:clamp(2rem,4vw,2.8rem);font-weight:800;letter-spacing:-.04em;line-height:1.1;color:var(--ink-2); }
.hp .sh-sub { font-size:14px;color:var(--muted);margin-top:6px; }

/* MAHASISWA CARDS */
.hp .mhs-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:14px; }
@media(min-width:640px)  { .hp .mhs-grid { grid-template-columns:repeat(3,1fr); } }
@media(min-width:1024px) { .hp .mhs-grid { grid-template-columns:repeat(4,1fr); } }
.hp .mhs-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-2xl);padding:22px;display:flex;flex-direction:column;align-items:flex-start;position:relative;overflow:hidden;text-decoration:none;transition:transform .4s var(--ease-b),box-shadow .35s,border-color .2s;box-shadow:var(--sh-xs); }
.hp .mhs-card::after { content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--blue),var(--cyan));transform:scaleX(0);transform-origin:left;transition:transform .4s var(--ease); }
.hp .mhs-card:hover { transform:translateY(-7px);box-shadow:var(--sh-xl);border-color:rgba(37,99,235,.14); }
.hp .mhs-card:hover::after { transform:scaleX(1); }
.hp .mhs-avatar { width:60px;height:60px;border-radius:18px;object-fit:cover;flex-shrink:0;margin-bottom:14px; }
.hp .mhs-avatar-ph { width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#fff;margin-bottom:14px;flex-shrink:0; }
.hp .mhs-name  { font-size:14px;font-weight:700;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;letter-spacing:-.01em; }
.hp .mhs-prodi { font-size:12px;color:var(--muted);margin-top:3px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden; }
.hp .mhs-kampus { display:flex;align-items:center;gap:4px;font-size:11.5px;color:var(--faint);margin-top:8px; }
.hp .mhs-status { display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:99px;font-size:10.5px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;margin-top:10px;border:1px solid; }
.hp .mhs-arrow { position:absolute;top:16px;right:16px;opacity:0;color:var(--blue);transition:opacity .2s,transform .3s var(--ease-b); }
.hp .mhs-card:hover .mhs-arrow { opacity:1;transform:translateX(2px) translateY(-2px); }

/* JOBS */
.hp .jobs-section { background:var(--bg-2, #eef0f8);padding:80px 0;position:relative; }
.hp .jobs-section::before { content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(37,99,235,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(37,99,235,.025) 1px,transparent 1px);background-size:44px 44px;pointer-events:none; }
.hp .jobs-grid { display:grid;grid-template-columns:1fr;gap:12px; }
@media(min-width:768px)  { .hp .jobs-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .hp .jobs-grid { grid-template-columns:repeat(3,1fr); } }
.hp .job-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-xl);padding:22px;display:flex;flex-direction:column;text-decoration:none;position:relative;overflow:hidden;transition:transform .35s var(--ease-b),box-shadow .3s,border-color .2s;box-shadow:var(--sh-xs); }
.hp .job-card:hover { transform:translateY(-6px);box-shadow:var(--sh-xl);border-color:rgba(37,99,235,.15); }
.hp .job-card-head { display:flex;align-items:flex-start;gap:14px;margin-bottom:14px; }
.hp .job-logo { width:48px;height:48px;border-radius:14px;flex-shrink:0;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:20px;overflow:hidden; }
.hp .job-logo img { width:100%;height:100%;object-fit:cover; }
.hp .job-title { font-size:14px;font-weight:700;color:var(--ink-2);letter-spacing:-.014em;line-height:1.35;margin-bottom:3px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .15s; }
.hp .job-card:hover .job-title { color:var(--blue); }
.hp .job-company { font-size:12.5px;font-weight:600;color:var(--muted); }
.hp .job-pills { display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px; }
.hp .job-pill { padding:4px 11px;border-radius:99px;font-size:11px;font-weight:700;border:1px solid; }
.hp .jp-tipe   { background:rgba(37,99,235,.07);color:var(--blue);border-color:rgba(37,99,235,.15); }
.hp .jp-loc    { background:rgba(0,0,0,.04);color:var(--muted);border-color:var(--border-2); }
.hp .jp-new    { background:rgba(5,150,105,.07);color:var(--emerald);border-color:rgba(5,150,105,.18); }
.hp .jp-hot    { background:rgba(225,29,72,.07);color:var(--rose);border-color:rgba(225,29,72,.18); }
.hp .job-footer { display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:12px;border-top:1px solid var(--border); }
.hp .job-time  { font-size:11.5px;color:var(--faint);font-weight:500; }
.hp .job-arrow { width:28px;height:28px;border-radius:9px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted);transition:all .25s var(--ease-b); }
.hp .job-card:hover .job-arrow { background:var(--blue);border-color:var(--blue);color:#fff;transform:translateX(2px) translateY(-2px); }
.hp .jobs-cta-banner { margin-top:32px;padding:28px 32px;border-radius:var(--r-2xl);background:var(--hero-bg);border:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;position:relative;overflow:hidden; }
.hp .jobs-cta-banner::before { content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.018) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.018) 1px,transparent 1px);background-size:40px 40px; }

/* ARTIKEL */
.hp .art-grid { display:grid;grid-template-columns:1fr;gap:20px; }
@media(min-width:640px)  { .hp .art-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .hp .art-grid { grid-template-columns:repeat(3,1fr); } }
.hp .art-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-2xl);overflow:hidden;text-decoration:none;display:flex;flex-direction:column;transition:transform .4s var(--ease-b),box-shadow .35s,border-color .2s;box-shadow:var(--sh-xs); }
.hp .art-card:hover { transform:translateY(-8px);box-shadow:var(--sh-xl);border-color:rgba(37,99,235,.14); }
.hp .art-img { height:190px;overflow:hidden;background:linear-gradient(135deg,#dbeafe,#e0f2fe);position:relative;flex-shrink:0; }
.hp .art-img img { width:100%;height:100%;object-fit:cover;transition:transform .6s var(--ease); }
.hp .art-card:hover .art-img img { transform:scale(1.07); }
.hp .art-img-ph { width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3rem;transition:transform .5s var(--ease); }
.hp .art-card:hover .art-img-ph { transform:scale(1.06); }
.hp .art-cat { position:absolute;top:12px;left:12px;font-size:10.5px;font-weight:700;padding:4px 12px;border-radius:99px;background:rgba(255,255,255,.92);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.6);color:var(--ink); }
.hp .art-body { padding:20px 22px;display:flex;flex-direction:column;flex:1; }
.hp .art-title { font-size:15px;font-weight:700;color:var(--ink-2);line-height:1.45;letter-spacing:-.015em;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .15s;margin-bottom:8px; }
.hp .art-card:hover .art-title { color:var(--blue); }
.hp .art-excerpt { font-size:12.5px;color:var(--muted);line-height:1.65;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:16px; }
.hp .art-meta { display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:14px;border-top:1px solid var(--border); }
.hp .art-author { display:flex;align-items:center;gap:8px; }
.hp .art-avatar { width:32px;height:32px;border-radius:10px;object-fit:cover;flex-shrink:0; }
.hp .art-avatar-ph { width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#fff;flex-shrink:0; }
.hp .art-auth-name { font-size:12px;font-weight:700;color:var(--ink-2);line-height:1.2; }
.hp .art-auth-time { font-size:11px;color:var(--faint); }
.hp .art-go { width:28px;height:28px;border-radius:9px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted);transition:all .25s var(--ease-b);flex-shrink:0; }
.hp .art-card:hover .art-go { background:var(--blue);border-color:var(--blue);color:#fff;transform:translateX(2px) translateY(-2px); }

/* EVENT */
.hp .ev-grid { display:grid;grid-template-columns:1fr;gap:18px; }
@media(min-width:640px)  { .hp .ev-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .hp .ev-grid { grid-template-columns:repeat(3,1fr); } }
.hp .ev-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-2xl);overflow:hidden;text-decoration:none;transition:transform .4s var(--ease-b),box-shadow .35s,border-color .2s;box-shadow:var(--sh-xs);display:flex;flex-direction:column; }
.hp .ev-card:hover { transform:translateY(-8px);box-shadow:var(--sh-xl);border-color:rgba(37,99,235,.14); }
.hp .ev-img  { height:175px;overflow:hidden;background:linear-gradient(135deg,#fef3c7,#fce7f3);position:relative;flex-shrink:0; }
.hp .ev-img img { width:100%;height:100%;object-fit:cover;transition:transform .6s var(--ease); }
.hp .ev-card:hover .ev-img img { transform:scale(1.06); }
.hp .ev-img-ph { width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3.5rem;transition:transform .5s var(--ease); }
.hp .ev-card:hover .ev-img-ph { transform:scale(1.06); }
.hp .ev-tipe-badge { position:absolute;top:12px;left:12px;font-size:10.5px;font-weight:700;padding:4px 12px;border-radius:99px;background:rgba(255,255,255,.92);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.5);color:var(--ink); }
.hp .ev-urgent { position:absolute;top:12px;right:12px;font-size:10.5px;font-weight:700;padding:4px 11px;border-radius:99px;background:#ef4444;color:#fff;box-shadow:0 2px 8px rgba(239,68,68,.4); }
.hp .ev-body  { padding:18px 20px;display:flex;flex-direction:column;flex:1; }
.hp .ev-title { font-size:15px;font-weight:700;color:var(--ink-2);line-height:1.4;letter-spacing:-.014em;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .15s;margin-bottom:12px; }
.hp .ev-card:hover .ev-title { color:var(--blue); }
.hp .ev-meta  { display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);margin-bottom:5px; }
.hp .ev-meta-icon { width:20px;height:20px;border-radius:6px;background:rgba(37,99,235,.07);display:flex;align-items:center;justify-content:center;font-size:10px;flex-shrink:0; }

/* TOPICS */
.hp .topic-grid { display:flex;flex-wrap:wrap;gap:10px;justify-content:center; }
.hp .topic-pill { display:inline-flex;align-items:center;gap:9px;padding:9px 18px;border-radius:99px;background:var(--surface);border:1.5px solid var(--border);text-decoration:none;box-shadow:var(--sh-xs);transition:all .35s var(--ease-b); }
.hp .topic-pill:hover { background:linear-gradient(135deg,var(--blue-d),var(--blue));border-color:transparent;transform:translateY(-4px) scale(1.03);box-shadow:0 14px 30px rgba(37,99,235,.3); }
.hp .topic-pill:hover .topic-name,.hp .topic-pill:hover .topic-count { color:#fff!important;background:rgba(255,255,255,.2)!important; }
.hp .topic-name  { font-size:12.5px;font-weight:700;color:var(--ink-2);transition:color .2s; }
.hp .topic-count { font-size:11px;font-weight:700;color:var(--muted);padding:2px 8px;border-radius:99px;background:var(--bg);transition:all .2s; }

/* TESTIMONIALS */
.hp .testi-grid { display:grid;grid-template-columns:1fr;gap:18px; }
@media(min-width:640px)  { .hp .testi-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .hp .testi-grid { grid-template-columns:repeat(3,1fr); } }
.hp .testi-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-2xl);padding:26px;position:relative;overflow:hidden;transition:transform .35s var(--ease-b),box-shadow .3s;box-shadow:var(--sh-xs); }
.hp .testi-card::before { content:'\201C';position:absolute;top:-12px;right:20px;font-size:130px;font-family:'Instrument Serif',Georgia,serif;line-height:1;color:rgba(37,99,235,.06);pointer-events:none;z-index:0; }
.hp .testi-card:hover { transform:translateY(-6px);box-shadow:var(--sh-lg); }
.hp .testi-stars { display:flex;gap:3px;margin-bottom:14px;position:relative;z-index:1; }
.hp .testi-text { font-size:14px;color:var(--muted);line-height:1.75;position:relative;z-index:1;margin-bottom:18px; }
.hp .testi-meta { display:flex;align-items:center;gap:10px;padding-top:16px;border-top:1px solid var(--border);position:relative;z-index:1; }
.hp .testi-av   { width:40px;height:40px;border-radius:12px;object-fit:cover;flex-shrink:0; }
.hp .testi-av-ph { width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:800;color:#fff;flex-shrink:0; }
.hp .testi-name { font-size:13px;font-weight:700;color:var(--ink-2);line-height:1.2; }
.hp .testi-pos  { font-size:11.5px;color:var(--muted);margin-top:2px; }
.hp .testi-form-wrap { max-width:640px;margin:52px auto 0;position:relative; }
.hp .testi-form-glow { position:absolute;inset:-4px;border-radius:calc(var(--r-3xl) + 4px);background:linear-gradient(135deg,rgba(37,99,235,.3),rgba(6,182,212,.2),rgba(124,58,237,.25));filter:blur(16px);opacity:.5;pointer-events:none; }
.hp .testi-form-card { background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-3xl);padding:36px;position:relative;overflow:hidden;box-shadow:var(--sh-xl); }
.hp .testi-form-card::before { content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--cyan),var(--violet));background-size:200% auto;animation:hp-grad 4s linear infinite; }
.hp .f-lbl { display:block;font-size:11.5px;font-weight:700;letter-spacing:.04em;color:var(--ink-2);margin-bottom:7px;text-transform:uppercase; }
.hp .f-inp { width:100%;background:var(--bg);border:1.5px solid var(--border-2);border-radius:var(--r-md);padding:12px 14px;font-size:13.5px;color:var(--ink);font-family:'Inter',sans-serif;transition:border-color .2s,box-shadow .2s,background .2s;outline:none; }
.hp .f-inp:focus { border-color:var(--blue);background:var(--surface);box-shadow:0 0 0 3px rgba(37,99,235,.1); }

/* CTA */
.hp .cta-wrap { padding:0 24px 80px; }
@media(min-width:1024px){ .hp .cta-wrap { padding-left:40px;padding-right:40px;max-width:1280px;margin:0 auto; } }
.hp .cta-box { background:var(--hero-bg);border-radius:var(--r-3xl);padding:64px 48px;text-align:center;position:relative;overflow:hidden; }
@media(max-width:640px){ .hp .cta-box { padding:44px 24px; } }
.hp .cta-grid { position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);background-size:50px 50px;pointer-events:none; }
.hp .cta-orb  { position:absolute;border-radius:50%;filter:blur(70px);pointer-events:none; }

@media(max-width:640px){
    .hp .hero { padding:48px 0 56px; }
    .hp .hero-h1 { font-size:2.2rem; }
    .hp .section { padding:56px 0; }
    .hp .mhs-avatar,.hp .mhs-avatar-ph { width:48px;height:48px;border-radius:14px; }
}
</style>

<div class="hp">

{{-- HERO --}}
<section class="hero">
    <div class="hero-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="scan"></div>
    <div class="noise"></div>

    <div class="mw hero-inner">
        <div class="a1">
            <div class="hero-badge">
                <span class="live-dot"></span>
                Platform Komunitas Mahasiswa · Aktif Sekarang
            </div>
        </div>
        <div class="a2">
            <h1 class="hero-h1">
                Temukan &amp; Bagikan<br>
                <span class="serif grad-text">Pengalaman Mahasiswa</span>
            </h1>
        </div>
        <div class="a3">
            <p class="hero-lead">Portal komunitas mahasiswa aktif, magang, dan alumni. Berbagi cerita, portofolio, dan informasi karir dalam satu tempat yang interaktif.</p>
        </div>
        <div class="hero-cta a4">
            <a href="/mahasiswa" class="btn btn-p">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                Lihat Mahasiswa
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="/register" class="btn btn-g">Daftar Gratis</a>
            <a href="/lowongan" class="btn btn-g" style="color:rgba(255,255,255,.55);">
                Lihat Lowongan
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="trust-row a5">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="avatars">
                    @foreach([['#3b82f6,#06b6d4','A'],['#7c3aed,#3b82f6','B'],['#06b6d4,#10b981','C'],['#f59e0b,#ef4444','D']] as [$grad,$l])
                    <div style="background:linear-gradient(135deg,{{ $grad }});">{{ $l }}</div>
                    @endforeach
                </div>
                <span>+{{ $totalMahasiswa }} mahasiswa bergabung</span>
            </div>
            <div class="sep"></div>
            <div style="display:flex;align-items:center;gap:5px;">
                @foreach(range(1,5) as $i)
                <svg width="13" height="13" viewBox="0 0 24 24" fill="#fbbf24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                @endforeach
                <span style="margin-left:4px;">Platform terpercaya</span>
            </div>
            <div class="sep"></div>
            <span>🔒 Gratis selamanya</span>
        </div>
    </div>
</section>

{{-- TICKER --}}
<div class="ticker-wrap" style="background:var(--hero-bg);border-color:rgba(255,255,255,.06);">
    <div class="ticker-inner">
        @foreach(array_fill(0,2,['Mahasiswa','Magang','Kerja','Alumni','Event','Artikel','Lowongan','Komunitas','Karir','Portofolio']) as $group)
            @foreach($group as $item)
            <div class="ticker-item"><span class="ticker-dot"></span>{{ $item }}</div>
            @endforeach
        @endforeach
    </div>
</div>

{{-- STATS --}}
<div class="stats-wrap">
    <div class="stats-grid">
        @foreach([
            ['value'=>$totalMahasiswa,'label'=>'Total Mahasiswa','icon'=>'👨‍🎓','bg'=>'rgba(59,130,246,.15)','accent'=>'#60a5fa'],
            ['value'=>$totalMagang,   'label'=>'Sedang Magang',  'icon'=>'🏢','bg'=>'rgba(217,119,6,.15)','accent'=>'#fbbf24'],
            ['value'=>$totalBekerja,  'label'=>'Sudah Bekerja',  'icon'=>'💼','bg'=>'rgba(16,185,129,.15)','accent'=>'#34d399'],
            ['value'=>$totalAlumni,   'label'=>'Alumni',         'icon'=>'🎓','bg'=>'rgba(167,139,250,.15)','accent'=>'#a78bfa'],
        ] as $s)
        <div class="stat-card sr" style="--sc-accent:{{ $s['accent'] }}">
            <div class="sc-icon" style="background:{{ $s['bg'] }};">{{ $s['icon'] }}</div>
            <div class="sc-num">{{ $s['value'] }}</div>
            <div class="sc-lbl">{{ $s['label'] }}</div>
        </div>
        @endforeach
    </div>
    <div style="height:56px;"></div>
</div>

{{-- MAHASISWA TERBARU --}}
<section class="section">
    <div class="mw">
        <div class="section-head sr">
            <div>
                <span class="lbl">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    Komunitas
                </span>
                <h2 class="sh-h2">Mahasiswa <span class="serif grad-text-dark">Terbaru</span></h2>
                <p class="sh-sub">Sambut teman-teman baru di komunitas 🤝</p>
            </div>
            <a href="/mahasiswa" class="link-arr">Lihat Semua <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
        <div class="mhs-grid">
            @foreach($mahasiswas as $i => $mhs)
            <a href="/mahasiswa/{{ $mhs->username }}" class="mhs-card sr" style="transition-delay:{{ $i * 0.055 }}s;">
                @if($mhs->avatar)
                    <img src="{{ asset($mhs->avatar) }}" class="mhs-avatar" alt="{{ $mhs->name }}">
                @else
                    <div class="mhs-avatar-ph" style="background:linear-gradient(135deg,{{ [['#3b82f6,#06b6d4'],['#7c3aed,#3b82f6'],['#06b6d4,#10b981'],['#f59e0b,#f97316']][$i % 4][0] }});">{{ strtoupper(substr($mhs->name,0,1)) }}</div>
                @endif
                <div class="mhs-name">{{ $mhs->name }}</div>
                <div class="mhs-prodi">{{ $mhs->prodi ?? 'Mahasiswa' }}</div>
                @if($mhs->kampus)
                <div class="mhs-kampus">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l8-4 8 4v14"/></svg>
                    {{ $mhs->kampus }}
                </div>
                @endif
                <span class="mhs-status {{ $mhs->status_color }}">{{ $mhs->status_icon }} {{ $mhs->status ?? 'Aktif' }}</span>
                <div class="mhs-arrow"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 17L17 7M7 7h10v10"/></svg></div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<hr class="div-grad" style="margin:0 40px;">

{{-- LOWONGAN & LAMARAN --}}
@php
    $latestLowongan = \App\Models\Lowongan::where(function($q){
            $q->whereNull('deadline')->orWhere('deadline', '>=', now());
        })->orderBy('created_at','desc')->take(6)->get();
@endphp

<section class="jobs-section">
    <div class="mw" style="position:relative;z-index:2;">
        <div class="section-head sr">
            <div>
                <span class="lbl">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                    Karir &amp; Magang
                </span>
                <h2 class="sh-h2">Lowongan &amp; <span class="serif grad-text-dark">Lamaran Kerja</span></h2>
                <p class="sh-sub">Peluang karir terbaru khusus mahasiswa dan fresh graduate 💼</p>
            </div>
            <a href="/lowongan" class="link-arr">Semua Lowongan <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>

        @if($latestLowongan->count() > 0)
        <div class="jobs-grid">
            @foreach($latestLowongan as $i => $l)
            @php
                $sisaHari = $l->deadline ? (int) now()->startOfDay()->diffInDays($l->deadline->startOfDay(), false) : null;
                $isHot = $sisaHari !== null && $sisaHari <= 5;
                $isNew = $l->created_at->diffInDays(now()) <= 3;
            @endphp
            <a href="/lowongan/{{ $l->id }}" class="job-card sr" style="transition-delay:{{ $i * 0.05 }}s;">
                <div class="job-card-head">
                    <div class="job-logo">
                        @if($l->logo) <img src="{{ asset($l->logo) }}" alt=""> @else 🏢 @endif
                    </div>
                    <div style="min-width:0;flex:1;">
                        <div class="job-title">{{ $l->judul }}</div>
                        <div class="job-company">{{ $l->perusahaan }}</div>
                    </div>
                </div>
                <div class="job-pills">
                    <span class="job-pill jp-tipe">{{ $l->tipe }}</span>
                    <span class="job-pill jp-loc">📍 {{ $l->lokasi }}</span>
                    @if($isNew) <span class="job-pill jp-new">✨ Baru</span> @endif
                    @if($isHot) <span class="job-pill jp-hot">🔥 {{ $sisaHari }}h lagi</span> @endif
                </div>
                <div class="job-footer">
                    <span class="job-time">{{ $l->created_at->diffForHumans() }}</span>
                    <div class="job-arrow"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:52px;background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-2xl);">
            <div style="font-size:2.5rem;margin-bottom:12px;">💼</div>
            <div style="font-size:15px;font-weight:700;color:var(--ink-2);">Belum ada lowongan tersedia</div>
            <div style="font-size:13px;color:var(--muted);margin-top:6px;">Periksa kembali nanti untuk peluang karir terbaru.</div>
        </div>
        @endif

        <div class="jobs-cta-banner sr">
            <div style="position:absolute;top:-80px;right:-60px;width:320px;height:320px;border-radius:50%;background:radial-gradient(circle,rgba(37,99,235,.2),transparent 65%);filter:blur(60px);pointer-events:none;"></div>
            <div style="position:relative;z-index:2;">
                <div style="font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.35);margin-bottom:8px;">Untuk Perusahaan</div>
                <div style="font-size:1.2rem;font-weight:800;color:#fff;letter-spacing:-.03em;line-height:1.3;">Pasang lowongan &amp; temukan<br><span style="font-family:'Instrument Serif',serif;font-style:italic;background:linear-gradient(135deg,#60a5fa,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">talenta terbaik kampus.</span></div>
            </div>
            <div style="position:relative;z-index:2;display:flex;gap:10px;flex-wrap:wrap;">
                <a href="/lowongan" class="btn btn-p" style="font-size:12.5px;padding:9px 20px;">Lihat Semua Lowongan</a>
                @auth
                <a href="/dashboard/lowongan/create" class="btn btn-g" style="font-size:12.5px;padding:9px 20px;">+ Pasang Lowongan</a>
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ARTIKEL TERBARU --}}
<section class="section">
    <div class="mw">
        <div class="section-head sr">
            <div>
                <span class="lbl">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                    Artikel &amp; Cerita
                </span>
                <h2 class="sh-h2">Artikel <span class="serif grad-text-dark">Terbaru</span></h2>
                <p class="sh-sub">Inspirasi, cerita, dan tips dari sesama mahasiswa 💡</p>
            </div>
            <a href="/artikel" class="link-arr">Semua Artikel <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
        <div class="art-grid">
            @foreach($latestPosts as $i => $post)
            <a href="/artikel/{{ $post->slug }}" class="art-card sr" style="transition-delay:{{ $i * 0.07 }}s;">
                <div class="art-img">
                    @if($post->cover_image)
                        <img src="{{ asset($post->cover_image) }}" alt="">
                    @else
                        <div class="art-img-ph" style="background:linear-gradient(135deg,{{ [['#dbeafe,#cffafe'],['#fef3c7,#fce7f3'],['#dcfce7,#d1fae5']][$i % 3][0] }});">📝</div>
                    @endif
                    <div class="art-cat">{{ $post->categori->name }}</div>
                </div>
                <div class="art-body">
                    <h3 class="art-title">{{ $post->title }}</h3>
                    <p class="art-excerpt">{!! strip_tags(Str::limit($post->body, 110)) !!}</p>
                    <div class="art-meta">
                        <div class="art-author">
                            @if($post->author->avatar)
                                <img src="{{ asset($post->author->avatar) }}" class="art-avatar" alt="">
                            @else
                                <div class="art-avatar-ph" style="background:linear-gradient(135deg,#7c3aed,#3b82f6);">{{ strtoupper(substr($post->author->name,0,1)) }}</div>
                            @endif
                            <div>
                                <div class="art-auth-name">{{ $post->author->name }}</div>
                                <div class="art-auth-time">{{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="art-go"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- UPCOMING EVENTS --}}
@php
    $upcomingEvents = \App\Models\Event::where('tanggal_mulai', '>=', now())
        ->orderBy('tanggal_mulai')->take(3)->get();
@endphp
@if($upcomingEvents->count() > 0)
<section class="section" style="background:var(--bg-2);padding-top:72px;padding-bottom:72px;">
    <div class="mw">
        <div class="section-head sr">
            <div>
                <span class="lbl">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    Events
                </span>
                <h2 class="sh-h2">Event <span class="serif grad-text-dark">Mendatang</span></h2>
                <p class="sh-sub">Tingkatkan skill dan jaringanmu 🚀</p>
            </div>
            <a href="/event" class="link-arr">Semua Event <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
        <div class="ev-grid">
            @foreach($upcomingEvents as $i => $ev)
            @php $days = (int) now()->diffInDays($ev->tanggal_mulai, false); @endphp
            <a href="/event/{{ $ev->id }}" class="ev-card sr" style="transition-delay:{{ $i * 0.07 }}s;">
                <div class="ev-img">
                    @if($ev->poster)
                        <img src="{{ asset($ev->poster) }}" alt="">
                    @else
                        <div class="ev-img-ph" style="background:linear-gradient(135deg,{{ [['#fef3c7,#fce7f3'],['#dbeafe,#cffafe'],['#dcfce7,#d1fae5']][$i % 3][0] }});">{{ $ev->tipe_icon }}</div>
                    @endif
                    <div class="ev-tipe-badge">{{ $ev->tipe_icon }} {{ $ev->tipe }}</div>
                    @if($days >= 0 && $days <= 7)
                    <div class="ev-urgent">{{ $days === 0 ? '🔴 Hari ini' : '⏳ '.$days.' hari' }}</div>
                    @endif
                </div>
                <div class="ev-body">
                    <h3 class="ev-title">{{ $ev->judul }}</h3>
                    <div class="ev-meta"><div class="ev-meta-icon">📅</div><span>{{ $ev->tanggal_mulai->translatedFormat('d F Y') }}</span></div>
                    <div class="ev-meta"><div class="ev-meta-icon">🕐</div><span>{{ $ev->tanggal_mulai->format('H:i') }} WIB</span></div>
                    @if($ev->lokasi)
                    <div class="ev-meta"><div class="ev-meta-icon">📍</div><span style="overflow:hidden;white-space:nowrap;text-overflow:ellipsis;">{{ $ev->lokasi }}</span></div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- TOPICS --}}
<section class="section" style="text-align:center;">
    <div class="mw">
        <div class="sr">
            <span class="lbl">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                Topik
            </span>
            <h2 class="sh-h2" style="text-align:center;">Jelajahi <span class="serif grad-text-dark">Topik</span></h2>
            <p class="sh-sub" style="margin-bottom:32px;">Temukan inspirasi berdasarkan ketertarikanmu</p>
        </div>
        <div class="topic-grid sr">
            @foreach($angkatans as $a)
            <a href="/topik/{{ $a->slug }}" class="topic-pill">
                <span class="topic-name {{ $a->color ?? '' }}">{{ $a->name }}</span>
                <span class="topic-count">{{ $a->posts_count }} artikel</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<hr class="div-grad" style="margin:0 40px;">

{{-- TESTIMONIALS --}}
@if($testimonials->count() > 0)
<section class="section">
    <div class="mw">
        <div class="sr" style="text-align:center;margin-bottom:40px;">
            <span class="lbl">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                Testimoni
            </span>
            <h2 class="sh-h2">Kata <span class="serif grad-text-dark">Mereka</span> 💬</h2>
            <p class="sh-sub">Pengalaman nyata dari member komunitas</p>
        </div>
        <div class="testi-grid">
            @foreach($testimonials as $i => $t)
            <div class="testi-card sr" style="transition-delay:{{ $i * 0.07 }}s;">
                <div class="testi-stars">
                    @for($s=1;$s<=5;$s++)
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $s <= $t->rating ? '#fbbf24' : '#e5e7eb' }}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    @endfor
                </div>
                <p class="testi-text">"{{ Str::limit($t->isi,145) }}"</p>
                <div class="testi-meta">
                    @if($t->user->avatar)
                        <img src="{{ asset($t->user->avatar) }}" class="testi-av" alt="">
                    @else
                        <div class="testi-av-ph" style="background:linear-gradient(135deg,{{ ['#7c3aed,#3b82f6','#3b82f6,#06b6d4','#059669,#34d399'][$i % 3] }});">{{ strtoupper(substr($t->user->name,0,1)) }}</div>
                    @endif
                    <div>
                        <div class="testi-name">{{ $t->user->name }}</div>
                        <div class="testi-pos">{{ $t->posisi_saat_ini ?? 'Alumni' }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @auth
        @if(!Auth::user()->testimonial)
        <div class="testi-form-wrap sr">
            <div class="testi-form-glow"></div>
            <div class="testi-form-card">
                <div style="text-align:center;margin-bottom:28px;">
                    <div style="width:56px;height:56px;margin:0 auto 16px;border-radius:18px;background:linear-gradient(135deg,#dbeafe,#cffafe);display:flex;align-items:center;justify-content:center;font-size:1.6rem;">✨</div>
                    <h3 style="font-size:1.35rem;font-weight:800;letter-spacing:-.03em;color:var(--ink-2);">Bagikan Testimonimu</h3>
                    <p style="font-size:13.5px;color:var(--muted);margin-top:6px;line-height:1.6;">Bantu mahasiswa lain terinspirasi dari perjalanan karirmu.</p>
                </div>
                @if(session('testi_success'))
                <div style="margin-bottom:18px;padding:13px 16px;border-radius:12px;background:rgba(5,150,105,.07);color:#047857;border:1px solid rgba(5,150,105,.2);font-size:13.5px;display:flex;align-items:center;gap:10px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('testi_success') }}
                </div>
                @endif
                @if(session('testi_error'))
                <div style="margin-bottom:18px;padding:13px 16px;border-radius:12px;background:rgba(239,68,68,.07);color:#b91c1c;border:1px solid rgba(239,68,68,.2);font-size:13.5px;">❌ {{ session('testi_error') }}</div>
                @endif
                <form action="{{ route('testimoni.store') }}" method="POST" style="display:flex;flex-direction:column;gap:18px;">
                    @csrf
                    <div>
                        <label class="f-lbl">Posisi / Pekerjaan Saat Ini</label>
                        <input type="text" name="posisi_saat_ini" value="{{ old('posisi_saat_ini') }}" placeholder="cth. Frontend Engineer di Tokopedia" class="f-inp">
                    </div>
                    <div>
                        <label class="f-lbl">Cerita Testimoni <span style="color:var(--rose);">*</span></label>
                        <textarea name="isi" rows="4" placeholder="Bagikan pengalamanmu..." class="f-inp" style="resize:none;">{{ old('isi') }}</textarea>
                        @error('isi')<p style="margin-top:6px;font-size:12px;color:#b91c1c;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="f-lbl">Rating Kepuasan</label>
                        <div style="display:flex;gap:10px;margin-top:4px;">
                            @for($ri=1;$ri<=5;$ri++)
                            <label style="cursor:pointer;">
                                <input type="radio" name="rating" value="{{ $ri }}" style="position:absolute;opacity:0;width:0;height:0;" {{ $ri==5?'checked':'' }}>
                                <span style="font-size:1.8rem;display:inline-block;transition:transform .2s;" onmouseover="this.style.transform='scale(1.3)'" onmouseout="this.style.transform=''">⭐</span>
                            </label>
                            @endfor
                        </div>
                    </div>
                    <button type="submit" class="btn btn-p" style="justify-content:center;width:100%;border-radius:14px;padding:13px 20px;">
                        Kirim Testimoni
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endif
        @endauth
    </div>
</section>
@endif

{{-- CTA FINAL --}}
<div class="cta-wrap">
    <div class="cta-box sr">
        <div class="cta-grid"></div>
        <div class="cta-orb" style="top:-120px;left:-100px;width:420px;height:420px;background:radial-gradient(circle,rgba(37,99,235,.28),transparent 65%);animation:hp-orbA 20s ease-in-out infinite;"></div>
        <div class="cta-orb" style="bottom:-100px;right:-80px;width:380px;height:380px;background:radial-gradient(circle,rgba(124,58,237,.24),transparent 65%);animation:hp-orbB 26s ease-in-out infinite;"></div>
        <div style="position:relative;z-index:5;max-width:680px;margin:0 auto;">
            <span class="lbl-dark" style="margin-bottom:20px;">
                <span style="width:6px;height:6px;border-radius:50%;background:#34d399;display:inline-block;"></span>
                Ayo Bergabung
            </span>
            <h2 style="font-size:clamp(2.2rem,5vw,3.8rem);font-weight:800;letter-spacing:-.046em;line-height:1.06;color:#fff;margin-bottom:16px;margin-top:16px;">
                Mulai Perjalanan<br>
                <span class="serif grad-text">Karirmu Sekarang.</span>
            </h2>
            <p style="font-size:15px;color:rgba(255,255,255,.38);max-width:420px;margin:0 auto 36px;line-height:1.75;">
                Ratusan mahasiswa telah saling terkoneksi, berbagi ilmu, dan menemukan peluang karir pertama mereka di sini.
            </p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-bottom:36px;">
                <a href="/register" class="btn btn-p">🔥 Daftar Gratis <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                <a href="/mahasiswa" class="btn btn-g">Jelajahi Dulu</a>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:24px;justify-content:center;font-size:12.5px;color:rgba(255,255,255,.3);">
                @foreach(['🔒 Gratis Selamanya','⚡ Daftar < 1 Menit','🤝 Komunitas Aktif','💼 Banyak Lowongan'] as $t)
                <span>{{ $t }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>

</div>{{-- /hp --}}

<script>
(function(){
    var io = new IntersectionObserver(function(entries){
        entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('on'); io.unobserve(e.target); } });
    }, { threshold:0.05, rootMargin:'0px 0px -16px 0px' });
    document.querySelectorAll('.hp .sr').forEach(function(el){ io.observe(el); });
})();
</script>
</x-layouts>