<x-layouts title="{{ $user->name }} · MahasiswaHub">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ═══════════════════════════════════════════════════════════
   ALL CSS SCOPED TO .prof-page — tidak menyentuh body/html
═══════════════════════════════════════════════════════════ */
.prof-page {
    --bg:       #f8f8fa;
    --surface:  #ffffff;
    --border:   rgba(0,0,0,0.07);
    --border-2: rgba(0,0,0,0.11);
    --ink:      #09090b;
    --ink-2:    #18181b;
    --muted:    #71717a;
    --faint:    #a1a1aa;
    --blue:     #2563eb;
    --blue-d:   #1d4ed8;
    --cyan:     #06b6d4;
    --emerald:  #059669;
    --violet:   #7c3aed;
    --rose:     #e11d48;
    --sh-xs: 0 1px 3px rgba(0,0,0,0.04);
    --sh-sm: 0 2px 8px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --sh-md: 0 4px 20px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
    --sh-lg: 0 8px 32px rgba(0,0,0,0.09);
    --sh-xl: 0 20px 60px rgba(0,0,0,0.10);
    --r-sm:  8px;  --r-md:  12px;
    --r-lg:  16px; --r-xl:  20px;
    --r-2xl: 24px; --r-3xl: 32px;
    --ease:  cubic-bezier(0.16,1,0.3,1);
    --t:  0.2s; --t2: 0.35s;
    font-family: 'Inter', -apple-system, system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
    background: var(--bg);
    min-height: 100vh;
}
/* Keyframes */
@keyframes pf-fadeUp { from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:none;} }
@keyframes pf-grad   { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
@keyframes pf-spin   { to{transform:rotate(360deg);} }
@keyframes pf-shimmer{ 0%{background-position:-200% 0;}100%{background-position:200% 0;} }
@keyframes pf-ring   { 0%,100%{opacity:.8;}50%{opacity:.4;} }
/* Scroll reveal */
.prof-page .psr { opacity:0; transform:translateY(18px); transition:opacity .55s var(--ease), transform .55s var(--ease); }
.prof-page .psr.on { opacity:1; transform:none; }
.prof-page .d1 { transition-delay:.06s; } .prof-page .d2 { transition-delay:.12s; }
.prof-page .d3 { transition-delay:.18s; } .prof-page .d4 { transition-delay:.24s; }
/* Layout */
.prof-page .pf-wrap { max-width:960px; margin:0 auto; padding:0 20px 80px; }
@media(min-width:768px){ .prof-page .pf-wrap { padding:0 32px 80px; } }
/* ── Buttons ── */
.prof-page .btn {
    display:inline-flex; align-items:center; gap:6px;
    font-size:13px; font-weight:700; padding:8px 16px;
    border-radius:var(--r-md); border:none; cursor:pointer;
    transition:all var(--t2) var(--ease); white-space:nowrap;
    font-family:'Inter',inherit; text-decoration:none;
}
.prof-page .btn-primary { background:var(--blue); color:#fff !important; box-shadow:0 4px 12px rgba(37,99,235,.25); }
.prof-page .btn-primary:hover { background:var(--blue-d); transform:translateY(-1px); box-shadow:0 6px 18px rgba(37,99,235,.35); }
.prof-page .btn-outline { background:var(--surface); color:var(--ink); border:1.5px solid var(--border-2); box-shadow:var(--sh-xs); }
.prof-page .btn-outline:hover { background:var(--bg); border-color:rgba(0,0,0,.18); transform:translateY(-1px); }
.prof-page .btn-ghost  { background:transparent; color:var(--muted); border:1.5px solid var(--border-2); }
.prof-page .btn-ghost:hover  { background:var(--surface); color:var(--ink); }
.prof-page .btn-dark   { background:#09090b; color:#fff !important; }
.prof-page .btn-dark:hover   { background:#27272a; transform:translateY(-1px); }
.prof-page .btn-sm { font-size:12px; padding:6px 13px; }
/* ══════════════════════════════════════
   BACK LINK
══════════════════════════════════════ */
.prof-page .back-link {
    display:inline-flex; align-items:center; gap:7px;
    font-size:13px; font-weight:600; color:var(--muted);
    padding:8px 16px; border-radius:99px;
    background:var(--surface); border:1.5px solid var(--border-2);
    box-shadow:var(--sh-xs);
    transition:all var(--t2) var(--ease); text-decoration:none;
    margin-bottom:28px; margin-top:24px;
}
.prof-page .back-link:hover { color:var(--ink); border-color:rgba(0,0,0,.14); transform:translateX(-2px); box-shadow:var(--sh-sm); }
.prof-page .back-link svg { transition:transform var(--t2) var(--ease); }
.prof-page .back-link:hover svg { transform:translateX(-3px); }
/* ══════════════════════════════════════
   INSTAGRAM-STYLE PROFILE HEADER
══════════════════════════════════════ */
.prof-page .pf-header {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-3xl); overflow:hidden;
    box-shadow:var(--sh-md); margin-bottom:20px;
    animation:pf-fadeUp .6s var(--ease) both;
}
/* Cover */
.prof-page .pf-cover {
    height:160px; position:relative; overflow:hidden;
    background:linear-gradient(135deg,#07070a 0%,#0f1728 45%,#1a2a6c 80%,#2563eb 100%);
}
@media(min-width:768px){ .prof-page .pf-cover { height:200px; } }
.prof-page .pf-cover-grid {
    position:absolute; inset:0; pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
    background-size:40px 40px;
    -webkit-mask-image:radial-gradient(ellipse 100% 100% at 50% 50%,black,transparent);
    mask-image:radial-gradient(ellipse 100% 100% at 50% 50%,black,transparent);
}
.prof-page .pf-cover-orb {
    position:absolute; border-radius:50%; pointer-events:none; filter:blur(60px);
}
/* Profile identity row */
.prof-page .pf-identity { padding:0 24px 24px; }
@media(min-width:640px){ .prof-page .pf-identity { padding:0 32px 28px; } }
.prof-page .pf-identity-row {
    display:flex; align-items:flex-end; justify-content:space-between;
    flex-wrap:wrap; gap:12px; margin-bottom:16px;
}
/* Avatar */
.prof-page .pf-avatar-wrap {
    position:relative; margin-top:-44px; flex-shrink:0;
    animation:pf-fadeUp .7s var(--ease) .1s both;
}
@media(min-width:640px){ .prof-page .pf-avatar-wrap { margin-top:-56px; } }
.prof-page .pf-avatar-ring {
    position:absolute; inset:-3px; border-radius:28px;
    background:linear-gradient(135deg,var(--blue),var(--cyan),var(--violet));
    animation:pf-ring 3s ease-in-out infinite;
    z-index:0;
}
.prof-page .pf-avatar {
    width:88px; height:88px; border-radius:24px;
    object-fit:cover; border:4px solid var(--surface);
    position:relative; z-index:1; background:var(--bg);
    box-shadow:var(--sh-md);
}
@media(min-width:640px){ .prof-page .pf-avatar { width:108px; height:108px; border-radius:28px; } }
/* Status badge */
.prof-page .pf-status {
    display:inline-flex; align-items:center; gap:5px;
    font-size:11px; font-weight:700; padding:4px 12px; border-radius:99px;
    background:var(--surface); border:1.5px solid var(--border-2);
    box-shadow:var(--sh-xs); letter-spacing:.02em;
    margin-bottom:4px;
}
.prof-page .pf-status-dot { width:6px; height:6px; border-radius:50%; flex-shrink:0; }
/* Name block */
.prof-page .pf-name-block { animation:pf-fadeUp .7s var(--ease) .15s both; }
.prof-page .pf-name {
    font-size:clamp(1.3rem,3vw,1.75rem); font-weight:800;
    letter-spacing:-.03em; color:var(--ink); line-height:1.1;
    margin-bottom:3px;
}
.prof-page .pf-username { font-size:13.5px; color:var(--faint); font-weight:500; }
/* Stats row — Instagram-style */
.prof-page .pf-stats {
    display:flex; gap:0;
    border:1.5px solid var(--border); border-radius:var(--r-xl);
    overflow:hidden; margin-bottom:16px;
    animation:pf-fadeUp .7s var(--ease) .2s both;
}
.prof-page .pf-stat { flex:1; padding:14px 10px; text-align:center; position:relative; cursor:default; transition:background var(--t); }
.prof-page .pf-stat:hover { background:var(--bg); }
.prof-page .pf-stat::after { content:''; position:absolute; top:20%; bottom:20%; right:0; width:1px; background:var(--border); }
.prof-page .pf-stat:last-child::after { display:none; }
.prof-page .pf-stat-num { font-size:1.25rem; font-weight:800; color:var(--ink); letter-spacing:-.03em; line-height:1; }
.prof-page .pf-stat-label { font-size:10px; color:var(--faint); font-weight:600; letter-spacing:.05em; text-transform:uppercase; margin-top:3px; }
/* Bio */
.prof-page .pf-bio { font-size:14px; color:var(--muted); line-height:1.7; margin-bottom:16px; max-width:520px; animation:pf-fadeUp .7s var(--ease) .22s both; }
/* Action buttons */
.prof-page .pf-actions { display:flex; gap:8px; flex-wrap:wrap; animation:pf-fadeUp .7s var(--ease) .26s both; }
/* Social pills */
.prof-page .pf-socials { display:flex; flex-wrap:wrap; gap:8px; padding-top:14px; border-top:1px solid var(--border); margin-top:16px; animation:pf-fadeUp .7s var(--ease) .3s both; }
.prof-page .pf-social {
    display:inline-flex; align-items:center; gap:6px;
    font-size:12px; font-weight:700; padding:6px 12px; border-radius:var(--r-sm);
    background:var(--bg); border:1.5px solid var(--border-2); color:var(--muted);
    text-decoration:none; transition:all var(--t2) var(--ease);
}
.prof-page .pf-social:hover { transform:translateY(-1px); box-shadow:var(--sh-sm); }
.prof-page .pf-social-ig:hover  { background:#fce7f3; border-color:#fbcfe8; color:#be185d; }
.prof-page .pf-social-li:hover  { background:#eff6ff; border-color:#bfdbfe; color:#1d4ed8; }
.prof-page .pf-social-gh:hover  { background:#f4f4f5; border-color:#d4d4d8; color:#09090b; }
/* ══════════════════════════════════════
   INSTAGRAM-STYLE HIGHLIGHTS (Academic Info)
══════════════════════════════════════ */
.prof-page .pf-highlights {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl); padding:20px 24px;
    box-shadow:var(--sh-xs); margin-bottom:20px;
    overflow-x:auto; scrollbar-width:none;
    animation:pf-fadeUp .6s var(--ease) .1s both;
}
.prof-page .pf-highlights::-webkit-scrollbar { display:none; }
.prof-page .pf-hl-row { display:flex; gap:20px; min-width:max-content; }
.prof-page .pf-hl-item { display:flex; flex-direction:column; align-items:center; gap:8px; cursor:default; }
.prof-page .pf-hl-ring {
    width:60px; height:60px; border-radius:50%; padding:2.5px;
    background:linear-gradient(135deg,var(--blue),var(--cyan));
    flex-shrink:0;
}
.prof-page .pf-hl-inner {
    width:100%; height:100%; border-radius:50%; background:var(--surface);
    display:flex; align-items:center; justify-content:center; font-size:1.25rem;
    border:2px solid var(--surface);
}
.prof-page .pf-hl-label { font-size:10.5px; font-weight:600; color:var(--muted); text-align:center; max-width:72px; line-height:1.3; }
/* ══════════════════════════════════════
   TAB NAVIGATION
══════════════════════════════════════ */
.prof-page .pf-tabs {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl); overflow:hidden;
    box-shadow:var(--sh-xs); margin-bottom:20px;
    animation:pf-fadeUp .6s var(--ease) .15s both;
}
.prof-page .pf-tab-nav { display:flex; border-bottom:1px solid var(--border); }
.prof-page .pf-tab-btn {
    flex:1; display:flex; align-items:center; justify-content:center; gap:8px;
    padding:14px 16px; font-size:13px; font-weight:700; color:var(--faint);
    background:none; border:none; cursor:pointer; font-family:'Inter',inherit;
    border-bottom:2px solid transparent; margin-bottom:-1px;
    transition:all var(--t2); letter-spacing:.01em;
}
.prof-page .pf-tab-btn:hover { color:var(--muted); background:var(--bg); }
.prof-page .pf-tab-btn.active { color:var(--blue); border-bottom-color:var(--blue); }
.prof-page .pf-tab-count { font-size:10.5px; font-weight:700; background:var(--bg); color:var(--faint); padding:2px 8px; border-radius:99px; }
.prof-page .pf-tab-btn.active .pf-tab-count { background:rgba(37,99,235,.1); color:var(--blue); }
.prof-page .pf-tab-panel { display:none; padding:24px; }
.prof-page .pf-tab-panel.active { display:block; }
/* ══════════════════════════════════════
   PORTFOLIO — Instagram grid style
══════════════════════════════════════ */
.prof-page .port-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; }
@media(min-width:640px){ .prof-page .port-grid { grid-template-columns:repeat(3,1fr); } }
.prof-page .port-item {
    position:relative; border-radius:var(--r-lg); overflow:hidden;
    background:var(--bg); border:1.5px solid var(--border);
    aspect-ratio:1/1; cursor:pointer; group:1;
    transition:transform var(--t2) var(--ease), box-shadow var(--t2), border-color var(--t2);
    text-decoration:none; display:block;
    opacity:0; transform:scale(.97);
    animation:pf-fadeUp .5s var(--ease) both;
}
.prof-page .port-item.on { opacity:1; transform:none; }
.prof-page .port-item:hover { transform:scale(1.02); box-shadow:var(--sh-lg); border-color:rgba(37,99,235,.15); }
.prof-page .port-thumb { width:100%; height:100%; object-fit:cover; transition:transform .5s var(--ease); }
.prof-page .port-item:hover .port-thumb { transform:scale(1.06); }
.prof-page .port-no-thumb {
    width:100%; height:100%; display:flex; flex-direction:column;
    align-items:center; justify-content:center; gap:10px;
    background:linear-gradient(135deg,var(--bg),var(--bg-2,#eceef4));
}
.prof-page .port-overlay {
    position:absolute; inset:0;
    background:linear-gradient(to top,rgba(9,9,11,.75) 0%,rgba(9,9,11,.2) 50%,transparent 100%);
    opacity:0; transition:opacity var(--t2); display:flex;
    flex-direction:column; justify-content:flex-end; padding:14px;
}
.prof-page .port-item:hover .port-overlay { opacity:1; }
.prof-page .port-overlay-title { font-size:12.5px; font-weight:700; color:#fff; line-height:1.3; margin-bottom:6px; }
.prof-page .port-overlay-meta { display:flex; gap:10px; }
.prof-page .port-overlay-tech { display:flex; gap:4px; flex-wrap:wrap; }
.prof-page .port-overlay-badge { font-size:10px; font-weight:700; padding:2px 8px; border-radius:99px; background:rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.2); }
.prof-page .port-link-icons { display:flex; gap:6px; margin-top:6px; }
.prof-page .port-link-btn {
    display:inline-flex; align-items:center; gap:4px;
    font-size:10.5px; font-weight:700; padding:4px 10px; border-radius:var(--r-sm);
    background:rgba(255,255,255,.12); color:#fff; border:1px solid rgba(255,255,255,.2);
    text-decoration:none; transition:background var(--t);
}
.prof-page .port-link-btn:hover { background:rgba(255,255,255,.25); }
/* Badge tipe on card top-left */
.prof-page .port-type-badge {
    position:absolute; top:10px; left:10px; z-index:2;
    font-size:9.5px; font-weight:800; padding:3px 9px; border-radius:99px;
    background:rgba(255,255,255,.9); backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.6); letter-spacing:.03em;
}
/* ── Port empty ── */
.prof-page .port-empty { text-align:center; padding:56px 24px; }
.prof-page .port-empty-icon { width:64px; height:64px; border-radius:20px; background:var(--bg); border:1.5px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:1.75rem; margin:0 auto 14px; }
/* ══════════════════════════════════════
   ARTICLES — List style
══════════════════════════════════════ */
.prof-page .article-list { display:flex; flex-direction:column; gap:14px; }
.prof-page .art-item {
    display:flex; align-items:stretch; gap:0;
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-xl); overflow:hidden;
    box-shadow:var(--sh-xs); text-decoration:none;
    transition:box-shadow var(--t2), border-color var(--t2), translate var(--t2) var(--ease);
    opacity:0; transform:translateY(12px);
}
.prof-page .art-item.on { opacity:1; transform:none; }
.prof-page .art-item:hover { translate:0 -3px; box-shadow:var(--sh-lg); border-color:rgba(37,99,235,.12); }
.prof-page .art-thumb-wrap { width:110px; flex-shrink:0; overflow:hidden; background:var(--bg); position:relative; }
@media(min-width:480px){ .prof-page .art-thumb-wrap { width:140px; } }
.prof-page .art-thumb { width:100%; height:100%; object-fit:cover; transition:transform .5s var(--ease); }
.prof-page .art-item:hover .art-thumb { transform:scale(1.06); }
.prof-page .art-no-thumb { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:1.75rem; background:var(--bg); }
.prof-page .art-body { flex:1; padding:16px 18px; display:flex; flex-direction:column; min-width:0; }
.prof-page .art-cat {
    display:inline-flex; align-items:center;
    font-size:10px; font-weight:800; padding:3px 9px; border-radius:99px;
    letter-spacing:.05em; text-transform:uppercase;
    margin-bottom:8px; width:fit-content;
}
.prof-page .art-title {
    font-size:14.5px; font-weight:700; color:var(--ink); line-height:1.4;
    letter-spacing:-.015em; margin-bottom:6px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    transition:color var(--t);
}
.prof-page .art-item:hover .art-title { color:var(--blue); }
.prof-page .art-excerpt { font-size:12.5px; color:var(--muted); line-height:1.65; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; flex:1; }
.prof-page .art-foot { display:flex; align-items:center; gap:14px; margin-top:10px; padding-top:10px; border-top:1px solid var(--border); }
.prof-page .art-meta { display:flex; align-items:center; gap:4px; font-size:11.5px; color:var(--faint); font-weight:500; }
.prof-page .art-read-more { margin-left:auto; display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:700; color:var(--blue); transition:gap var(--t); }
.prof-page .art-item:hover .art-read-more { gap:7px; }
/* Art empty */
.prof-page .art-empty { text-align:center; padding:56px 24px; }
.prof-page .art-empty-icon { width:64px; height:64px; border-radius:20px; background:var(--bg); border:1.5px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:1.75rem; margin:0 auto 14px; }
/* ══════════════════════════════════════
   QR / INFO SIDEBAR CARD (optional, compact)
══════════════════════════════════════ */
.prof-page .qr-card {
    background:var(--surface); border:1.5px solid var(--border);
    border-radius:var(--r-2xl); padding:20px 24px;
    box-shadow:var(--sh-xs); text-align:center;
    animation:pf-fadeUp .6s var(--ease) .2s both; margin-bottom:20px;
}
#pf-qr-canvas { border-radius:12px; display:block; margin:0 auto; }
/* Toast */
.prof-page .pf-toast {
    position:fixed; bottom:28px; left:50%; transform:translateX(-50%) translateY(12px);
    background:#09090b; color:#fff; font-size:13.5px; font-weight:600;
    padding:10px 22px; border-radius:99px; z-index:9999; pointer-events:none;
    opacity:0; transition:all .3s var(--ease); white-space:nowrap;
    box-shadow:0 8px 32px rgba(0,0,0,.25);
}
.prof-page .pf-toast.show { opacity:1; transform:translateX(-50%) translateY(0); }
@media(max-width:520px){
    .prof-page .pf-cover { height:130px; }
    .prof-page .port-grid { grid-template-columns:repeat(2,1fr); }
}
</style>
<div class="prof-page">
<div class="pf-wrap">
    {{-- Back link --}}
    <a href="/mahasiswa" class="back-link">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Direktori Mahasiswa
    </a>
    {{-- ══ PROFILE HEADER ══ --}}
    <div class="pf-header">
        {{-- Cover --}}
        <div class="pf-cover">
            <div class="pf-cover-grid"></div>
            <div class="pf-cover-orb" style="width:500px;height:500px;top:-200px;right:-100px;background:radial-gradient(circle,rgba(37,99,235,.25),transparent 65%);"></div>
            <div class="pf-cover-orb" style="width:300px;height:300px;bottom:-100px;left:60px;background:radial-gradient(circle,rgba(6,182,212,.15),transparent 65%);"></div>
        </div>
        {{-- Identity --}}
        <div class="pf-identity">
            <div class="pf-identity-row">
                {{-- Avatar --}}
                <div class="pf-avatar-wrap">
                    <div class="pf-avatar-ring"></div>
                    <img src="{{ $user->avatar ? asset($user->avatar) : asset('img/avatar_default.png') }}"
                         class="pf-avatar" alt="Avatar {{ $user->name }}">
                </div>
                {{-- Status + Actions --}}
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;padding-bottom:4px;">
                    <span class="pf-status {{ $user->status_color }}">
                        <span class="pf-status-dot" style="background:{{ str_contains($user->status_color ?? '', 'green') ? '#22c55e' : 'currentColor' }};"></span>
                        {{ $user->status_icon ?? '' }} {{ $user->status ?? 'Aktif' }}
                    </span>
                    <div class="pf-actions">
                        @if($user->instagram)
                        <a href="https://instagram.com/{{ ltrim($user->instagram,'@') }}" target="_blank" class="btn btn-dark btn-sm">
                            <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            Follow
                        </a>
                        @endif
                        <button onclick="pfCopyLink()" class="btn btn-outline btn-sm">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            Salin Link
                        </button>
                    </div>
                </div>
            </div>
            {{-- Name --}}
            <div class="pf-name-block" style="margin-bottom:14px;">
                <div class="pf-name">{{ $user->name }}</div>
                <div class="pf-username">{{ $user->username }}</div>
            </div>
            {{-- Stats row --}}
            <div class="pf-stats">
                <div class="pf-stat">
                    <div class="pf-stat-num">{{ $user->posts->count() }}</div>
                    <div class="pf-stat-label">Artikel</div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-num">{{ number_format($user->posts->sum('views')) }}</div>
                    <div class="pf-stat-label">Views</div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-num">{{ $user->portfolios->count() }}</div>
                    <div class="pf-stat-label">Portfolio</div>
                </div>
                <div class="pf-stat">
                    <div class="pf-stat-num">{{ $user->posts->sum(fn($p) => $p->likes()->count()) }}</div>
                    <div class="pf-stat-label">Likes</div>
                </div>
            </div>
            {{-- Bio --}}
            @if($user->bio)
            <p class="pf-bio">{{ $user->bio }}</p>
            @endif
            {{-- Social links --}}
            @if($user->linkedin || $user->github || $user->instagram)
            <div class="pf-socials">
                @if($user->instagram)
                <a href="https://instagram.com/{{ ltrim($user->instagram,'@') }}" target="_blank" class="pf-social pf-social-ig">
                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0 10.325c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4z"/></svg>
                    Instagram
                </a>
                @endif
                @if($user->linkedin)
                <a href="{{ $user->linkedin }}" target="_blank" class="pf-social pf-social-li">
                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    LinkedIn
                </a>
                @endif
                @if($user->github)
                <a href="{{ $user->github }}" target="_blank" class="pf-social pf-social-gh">
                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    GitHub
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
    {{-- ══ HIGHLIGHTS — Academic info, Instagram-style ══ --}}
    <div class="pf-highlights">
        <div class="pf-hl-row">
            @foreach(array_filter([
                [$user->prodi,    '🎓', $user->prodi ?? 'Prodi'],
                [$user->kampus,   '🏛️', $user->kampus ?? 'Kampus'],
                [$user->angkatan,'📅', 'Angkatan '.($user->angkatan ?? '')],
                [$user->nim,     '🪪', 'NIM '.$user->nim],
                [$user->tempat_magang && in_array($user->status ?? '', ['Magang','Bekerja']), '💼', ($user->status === 'Bekerja' ? 'Bekerja' : 'Magang').' @ '.($user->tempat_magang ?? '')],
            ], fn($r) => !empty($r[0])) as [$_, $icon, $label])
            <div class="pf-hl-item">
                <div class="pf-hl-ring">
                    <div class="pf-hl-inner">{{ $icon }}</div>
                </div>
                <span class="pf-hl-label">{{ Str::limit($label, 18) }}</span>
            </div>
            @endforeach
            {{-- QR highlight --}}
            <div class="pf-hl-item" style="cursor:pointer;" onclick="document.getElementById('qr-modal').classList.remove('hidden')">
                <div class="pf-hl-ring" style="background:linear-gradient(135deg,#7c3aed,#ec4899);">
                    <div class="pf-hl-inner">🔳</div>
                </div>
                <span class="pf-hl-label">QR Code</span>
            </div>
        </div>
    </div>
    {{-- ══ TAB CONTENT ══ --}}
    <div class="pf-tabs">
        <div class="pf-tab-nav">
            <button class="pf-tab-btn active" onclick="pfTab(this,'tab-port')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Portfolio
                <span class="pf-tab-count">{{ $user->portfolios->count() }}</span>
            </button>
            <button class="pf-tab-btn" onclick="pfTab(this,'tab-art')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Artikel
                <span class="pf-tab-count">{{ $user->posts->count() }}</span>
            </button>
        </div>
        {{-- PORTFOLIO PANEL --}}
        <div class="pf-tab-panel active" id="tab-port">
            @if($user->portfolios->count() > 0)
            <div class="port-grid">
                @foreach($user->portfolios as $i => $port)
                <div class="port-item" data-idx="{{ $i }}" style="animation-delay:{{ $i * 0.06 }}s;">
                    @if($port->thumbnail)
                    <img src="{{ asset($port->thumbnail) }}" class="port-thumb" alt="{{ $port->judul }}">
                    @else
                    <div class="port-no-thumb">
                        <span style="font-size:2.5rem;">🖥️</span>
                        <span style="font-size:11px;font-weight:700;color:var(--muted);text-align:center;padding:0 10px;">{{ Str::limit($port->judul, 24) }}</span>
                    </div>
                    @endif
                    <div class="port-type-badge">Portfolio</div>
                    <div class="port-overlay">
                        <div class="port-overlay-title">{{ $port->judul }}</div>
                        @if($port->teknologi_array)
                        <div class="port-overlay-tech">
                            @foreach(array_slice($port->teknologi_array, 0, 3) as $tech)
                            <span class="port-overlay-badge">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        @endif
                        <div class="port-link-icons" style="margin-top:8px;">
                            @if($port->link_demo)
                            <a href="{{ $port->link_demo }}" target="_blank" class="port-link-btn" onclick="event.stopPropagation()">
                                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Demo
                            </a>
                            @endif
                            @if($port->link_github)
                            <a href="{{ $port->link_github }}" target="_blank" class="port-link-btn" onclick="event.stopPropagation()">
                                <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                Code
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="port-empty">
                <div class="port-empty-icon">🖥️</div>
                <div style="font-size:15px;font-weight:800;color:var(--ink);margin-bottom:6px;">Belum Ada Portfolio</div>
                <p style="font-size:13.5px;color:var(--muted);">Pengguna ini belum menambahkan proyek portfolio.</p>
            </div>
            @endif
        </div>
        {{-- ARTIKEL PANEL --}}
        <div class="pf-tab-panel" id="tab-art">
            @forelse($user->posts as $i => $post)
            <div class="article-list" style="padding-bottom:0;">
                <a href="/artikel/{{ $post->slug }}" class="art-item" data-artidx="{{ $i }}" style="margin-bottom:14px;">
                    <div class="art-thumb-wrap">
                        @if($post->cover_image)
                        <img src="{{ asset($post->cover_image) }}" class="art-thumb" alt="{{ $post->title }}">
                        @else
                        <div class="art-no-thumb">📝</div>
                        @endif
                    </div>
                    <div class="art-body">
                        <span class="art-cat {{ $post->categori->color ?? 'bg-slate-100 text-slate-600' }}">{{ $post->categori->name ?? 'Artikel' }}</span>
                        <div class="art-title">{{ $post->title }}</div>
                        @if(isset($post->excerpt))
                        <div class="art-excerpt">{{ $post->excerpt }}</div>
                        @endif
                        <div class="art-foot">
                            <span class="art-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                {{ number_format($post->views) }}
                            </span>
                            <span class="art-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                                {{ $post->likes()->count() }}
                            </span>
                            <span class="art-meta">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                                {{ $post->comments->count() }}
                            </span>
                            <span class="art-meta" style="margin-left:auto;">{{ $post->created_at->diffForHumans() }}</span>
                            <span class="art-read-more">
                                Baca
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="art-empty">
                <div class="art-empty-icon">📝</div>
                <div style="font-size:15px;font-weight:800;color:var(--ink);margin-bottom:6px;">Belum Ada Artikel</div>
                <p style="font-size:13.5px;color:var(--muted);">Pengguna ini belum mempublikasikan tulisan apapun.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>{{-- /pf-wrap --}}
{{-- QR Modal --}}
<div id="qr-modal" class="hidden" style="position:fixed;inset:0;z-index:9998;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:24px;padding:32px;max-width:300px;width:100%;text-align:center;box-shadow:0 24px 64px rgba(0,0,0,.2);animation:pf-fadeUp .4s cubic-bezier(0.16,1,0.3,1) both;">
        <div style="font-size:14px;font-weight:800;color:#09090b;margin-bottom:4px;">{{ $user->name }}</div>
        <div style="font-size:12px;color:#a1a1aa;margin-bottom:20px;">{{ $user->username }}</div>
        <div style="display:inline-flex;padding:12px;background:#f8f8fa;border-radius:16px;border:1.5px solid rgba(0,0,0,.07);margin-bottom:16px;">
            <canvas id="pf-qr-canvas"></canvas>
        </div>
        <p style="font-size:12px;color:#a1a1aa;margin-bottom:16px;">Scan to view profile</p>
        <div style="display:flex;gap:8px;">
            <button onclick="pfDownloadQR()" style="flex:1;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px;background:#f4f4f5;border-radius:12px;font-size:12.5px;font-weight:700;color:#09090b;border:none;cursor:pointer;font-family:inherit;transition:background .2s;" onmouseover="this.style.background='#e4e4e7'" onmouseout="this.style.background='#f4f4f5'">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Download
            </button>
            <button onclick="document.getElementById('qr-modal').style.display='none'" style="flex:1;display:inline-flex;align-items:center;justify-content:center;padding:9px;background:#09090b;border-radius:12px;font-size:12.5px;font-weight:700;color:#fff;border:none;cursor:pointer;font-family:inherit;">
                Tutup
            </button>
        </div>
    </div>
</div>
{{-- Toast --}}
<div class="pf-toast" id="pf-toast">Link disalin!</div>
</div>{{-- /prof-page --}}
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
(function(){
    'use strict';
    /* QR Code */
    if(window.QRCode){
        QRCode.toCanvas(document.getElementById('pf-qr-canvas'), "{{ url('/mahasiswa/'.$user->username) }}", {
            width: 160,
            margin: 1,
            color: { dark:'#09090b', light:'#ffffff' },
            errorCorrectionLevel: 'H'
        }, function (error) {
            if (error) console.error(error);
        });
    } else {
        // Fallback using API if the script fails to load
        var canvas = document.getElementById('pf-qr-canvas');
        var ctx = canvas.getContext('2d');
        var img = new Image();
        img.onload = function() {
            canvas.width = 160;
            canvas.height = 160;
            ctx.drawImage(img, 0, 0, 160, 160);
        };
        img.crossOrigin = "Anonymous";
        img.src = "https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode(url('/mahasiswa/'.$user->username)) }}";
    }

    /* QR Modal */
    const qrModal = document.getElementById('qr-modal');
    document.querySelectorAll('.prof-page .pf-hl-item').forEach(el => {
        if(el.querySelector('.pf-hl-inner')?.textContent.trim() === '🔳'){
            el.addEventListener('click', () => {
                qrModal.style.display = 'flex';
                qrModal.classList.remove('hidden');
            });
        }
    });
    /* Download QR */
    window.pfDownloadQR = function(){
        const c = document.getElementById('pf-qr-canvas');
        const a = document.createElement('a');
        a.download = 'qr-{{ $user->username }}.png';
        a.href = c.toDataURL();
        a.click();
    };
    /* Copy link */
    window.pfCopyLink = function(){
        navigator.clipboard.writeText(window.location.href).then(() => {
            const t = document.getElementById('pf-toast');
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 2200);
        });
    };
    /* Tab switcher */
    window.pfTab = function(btn, panelId){
        document.querySelectorAll('.prof-page .pf-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.prof-page .pf-tab-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(panelId).classList.add('active');
    };
    /* Scroll reveal */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if(e.isIntersecting){ e.target.classList.add('on'); io.unobserve(e.target); }
        });
    }, { threshold:0.05, rootMargin:'0px 0px -20px 0px' });
    document.querySelectorAll('.prof-page .psr').forEach(el => io.observe(el));
    /* Portfolio grid stagger */
    const portItems = document.querySelectorAll('.prof-page .port-item');
    const pio = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if(e.isIntersecting){
                const idx = parseInt(e.target.dataset.idx || 0);
                setTimeout(() => e.target.classList.add('on'), idx * 60);
                pio.unobserve(e.target);
            }
        });
    }, { threshold:0.04 });
    portItems.forEach(c => pio.observe(c));
    /* Article stagger */
    const artItems = document.querySelectorAll('.prof-page .art-item');
    const aio = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if(e.isIntersecting){
                const idx = parseInt(e.target.dataset.artidx || 0);
                setTimeout(() => e.target.classList.add('on'), idx * 50);
                aio.unobserve(e.target);
            }
        });
    }, { threshold:0.04 });
    artItems.forEach(c => aio.observe(c));
    /* Re-trigger observers when tab changes */
    document.querySelectorAll('.prof-page .pf-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            setTimeout(() => {
                portItems.forEach(c => { if(!c.classList.contains('on')) pio.observe(c); });
                artItems.forEach(c => { if(!c.classList.contains('on')) aio.observe(c); });
            }, 50);
        });
    });
})();
</script>
</x-layouts>