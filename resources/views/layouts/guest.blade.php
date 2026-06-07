<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name','MahasiswaHub') }}</title>
    <meta name="description" content="MahasiswaHub — Platform komunitas mahasiswa Indonesia. Temukan artikel, lowongan, portofolio, dan direktori mahasiswa terlengkap.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
    <style>
    /* ── Reset minimal untuk guest layout ── */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; height: 100%; }
    body {
        font-family: 'Inter', -apple-system, system-ui, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        background: #07070a;
        overflow: hidden;
    }
    /* ─── Keyframes ─── */
    @keyframes gl-orbA  { 0%,100%{transform:translate(0,0) scale(1);}50%{transform:translate(35px,-28px) scale(1.06);} }
    @keyframes gl-orbB  { 0%,100%{transform:translate(0,0);}50%{transform:translate(-28px,22px);} }
    @keyframes gl-scan  { 0%{top:-1%;}100%{top:102%;} }
    @keyframes gl-blink { 0%,100%{opacity:1;}50%{opacity:.2;} }
    @keyframes gl-pulse { 0%,100%{transform:scale(1);opacity:.6;}50%{transform:scale(1.6);opacity:0;} }
    @keyframes gl-grad  { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
    @keyframes gl-in    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:none;} }
    @keyframes gl-ticker{ 0%{transform:translateX(0);}100%{transform:translateX(-50%);} }
    /* ─── Shell ─── */
    .gl-shell {
        display: grid;
        grid-template-columns: 1fr;
        height: 100vh;
        width: 100vw;
        overflow: hidden;
    }
    @media (min-width: 1024px) {
        .gl-shell { grid-template-columns: 1fr 1fr; }
    }
    /* ════════════════════════════════
       LEFT PANEL — Dark cinematic
    ════════════════════════════════ */
    .gl-left {
        display: none;
        flex-direction: column;
        justify-content: space-between;
        padding: 48px 52px;
        background: #07070a;
        position: relative;
        overflow: hidden;
    }
    @media (min-width: 1024px) { .gl-left { display: flex; } }
    /* Dot grid */
    .gl-grid {
        position: absolute; inset: 0; pointer-events: none;
        background-image:
            linear-gradient(rgba(255,255,255,.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.022) 1px, transparent 1px);
        background-size: 52px 52px;
        -webkit-mask-image: radial-gradient(ellipse 90% 80% at 50% 35%, black, transparent);
        mask-image: radial-gradient(ellipse 90% 80% at 50% 35%, black, transparent);
    }
    /* Orbs */
    .gl-orb {
        position: absolute; border-radius: 50%;
        filter: blur(100px); pointer-events: none;
    }
    .gl-orb-1 {
        width: 580px; height: 580px; top: -200px; left: -120px;
        background: radial-gradient(circle, rgba(37,99,235,.22), transparent 65%);
        animation: gl-orbA 24s ease-in-out infinite;
    }
    .gl-orb-2 {
        width: 420px; height: 420px; bottom: -80px; right: -80px;
        background: radial-gradient(circle, rgba(6,182,212,.15), transparent 65%);
        animation: gl-orbB 30s ease-in-out infinite;
    }
    .gl-orb-3 {
        width: 280px; height: 280px; top: 40%; left: 45%;
        background: radial-gradient(circle, rgba(124,58,237,.1), transparent 65%);
        animation: gl-orbA 18s ease-in-out 5s infinite;
    }
    /* Scan line */
    .gl-scan {
        position: absolute; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(96,165,250,.45) 20%, rgba(34,211,238,.7) 50%, rgba(96,165,250,.45) 80%, transparent);
        animation: gl-scan 10s linear infinite; pointer-events: none; z-index: 1;
    }
    /* Noise texture */
    .gl-noise {
        position: absolute; inset: 0; opacity: .018; pointer-events: none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        background-size: 160px 160px;
    }
    /* Content layers */
    .gl-left-top, .gl-left-bot { position: relative; z-index: 2; }
    /* Logo */
    .gl-logo {
        display: inline-flex; align-items: center; gap: 11px;
        text-decoration: none; margin-bottom: 64px;
    }
    .gl-logo-mark {
        width: 38px; height: 38px; border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 900; color: #fff; letter-spacing: -.03em;
        box-shadow: 0 4px 20px rgba(37,99,235,.45), inset 0 1px 0 rgba(255,255,255,.2);
    }
    .gl-logo-text {
        font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -.025em;
    }
    /* Live badge */
    .gl-badge {
        display: inline-flex; align-items: center; gap: 9px;
        font-size: 11px; font-weight: 700; letter-spacing: .05em;
        color: rgba(255,255,255,.45); padding: 6px 14px; border-radius: 99px;
        background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.09);
        margin-bottom: 22px;
    }
    .gl-badge-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #22d3ee; box-shadow: 0 0 10px rgba(34,211,238,.9);
        animation: gl-blink 2.2s ease-in-out infinite; position: relative; flex-shrink: 0;
    }
    .gl-badge-dot::before {
        content: ''; position: absolute; inset: -5px; border-radius: 50%;
        border: 1px solid rgba(34,211,238,.28);
        animation: gl-pulse 2.2s ease-out infinite;
    }
    /* Headline */
    .gl-headline {
        font-size: clamp(2.1rem, 3.2vw, 3rem);
        font-weight: 800; letter-spacing: -.048em; line-height: 1.07;
        color: #fff; margin-bottom: 18px;
        animation: gl-in .8s cubic-bezier(0.16,1,.3,1) .1s both;
    }
    .gl-headline .serif {
        font-family: 'Instrument Serif', Georgia, serif; font-style: italic; font-weight: 400;
        background: linear-gradient(135deg, #60a5fa, #22d3ee);
        background-size: 200% auto;
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        animation: gl-grad 5s ease infinite;
    }
    .gl-subtext {
        font-size: 14.5px; color: rgba(255,255,255,.38); line-height: 1.75;
        max-width: 340px; margin-bottom: 44px;
        animation: gl-in .8s cubic-bezier(0.16,1,.3,1) .18s both;
    }
    /* Feature list */
    .gl-features {
        display: flex; flex-direction: column; gap: 13px; margin-bottom: 52px;
        animation: gl-in .8s cubic-bezier(0.16,1,.3,1) .24s both;
    }
    .gl-feature {
        display: flex; align-items: center; gap: 13px;
    }
    .gl-feature-icon {
        width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 15px;
        background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.08);
    }
    .gl-feature-text {
        font-size: 13.5px; color: rgba(255,255,255,.5); font-weight: 500; line-height: 1.5;
    }
    .gl-feature-text strong { color: rgba(255,255,255,.8); font-weight: 700; }
    /* Stats */
    .gl-stats {
        display: flex; gap: 0;
        background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07);
        border-radius: 16px; overflow: hidden; width: fit-content;
        animation: gl-in .8s cubic-bezier(0.16,1,.3,1) .32s both;
    }
    .gl-stat { padding: 16px 22px; position: relative; }
    .gl-stat::after {
        content: ''; position: absolute; top: 20%; bottom: 20%; right: 0;
        width: 1px; background: rgba(255,255,255,.07);
    }
    .gl-stat:last-child::after { display: none; }
    .gl-stat-num {
        font-size: 1.35rem; font-weight: 900; color: #fff; letter-spacing: -.04em;
        line-height: 1;
    }
    .gl-stat-label {
        font-size: 10px; color: rgba(255,255,255,.28); font-weight: 600;
        letter-spacing: .04em; text-transform: uppercase; margin-top: 3px;
    }
    .gl-disclaimer {
        font-size: 11px; color: rgba(255,255,255,.18); font-weight: 500; margin-top: 12px;
    }
    /* Testimonial card */
    .gl-testi {
        background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08);
        border-radius: 16px; padding: 18px 20px; margin-top: 20px;
        animation: gl-in .8s cubic-bezier(0.16,1,.3,1) .38s both;
    }
    .gl-testi-text {
        font-size: 13px; color: rgba(255,255,255,.55); line-height: 1.7;
        font-style: italic; margin-bottom: 12px;
    }
    .gl-testi-author { display: flex; align-items: center; gap: 9px; }
    .gl-testi-ava {
        width: 28px; height: 28px; border-radius: 9px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; color: #fff;
    }
    .gl-testi-name { font-size: 12px; font-weight: 700; color: rgba(255,255,255,.5); }
    .gl-testi-role { font-size: 10.5px; color: rgba(255,255,255,.28); }
    /* ════════════════════════════════
       RIGHT PANEL — White form area
    ════════════════════════════════ */
    .gl-right {
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        padding: 32px 24px;
        position: relative;
    }
    @media (min-width: 640px)  { .gl-right { padding: 48px 40px; } }
    @media (min-width: 1024px) {
        .gl-right { padding: 52px 72px; border-left: 1.5px solid rgba(0,0,0,.06); }
    }
    .gl-right-inner { width: 100%; max-width: 400px; }
    /* Mobile logo (hidden on desktop) */
    .gl-mobile-logo {
        display: flex; align-items: center; gap: 9px; margin-bottom: 32px;
    }
    @media (min-width: 1024px) { .gl-mobile-logo { display: none; } }
    .gl-mobile-mark {
        width: 32px; height: 32px; border-radius: 9px;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 900; color: #fff;
        box-shadow: 0 4px 14px rgba(37,99,235,.35);
    }
    .gl-mobile-name {
        font-size: 15px; font-weight: 800; color: #09090b; letter-spacing: -.025em;
    }
    /* Footer link */
    .gl-foot {
        text-align: center; margin-top: 20px;
        font-size: 12.5px; color: #a1a1aa;
    }
    .gl-foot a { color: #2563eb; font-weight: 600; text-decoration: none; }
    .gl-foot a:hover { text-decoration: underline; text-underline-offset: 3px; }
    /* Right-side decorative bottom strip */
    .gl-right-strip {
        position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, #2563eb, #06b6d4, #7c3aed);
        background-size: 200% auto; animation: gl-grad 4s ease infinite;
    }
    </style>
</head>
<body>
<div class="gl-shell">
    {{-- ════ LEFT — Branding & Social Proof ════ --}}
    <div class="gl-left">
        <div class="gl-grid"></div>
        <div class="gl-orb gl-orb-1"></div>
        <div class="gl-orb gl-orb-2"></div>
        <div class="gl-orb gl-orb-3"></div>
        <div class="gl-scan"></div>
        <div class="gl-noise"></div>
        {{-- Top content --}}
        <div class="gl-left-top">
            <a href="/" class="gl-logo">
                <div class="gl-logo-mark">M</div>
                <span class="gl-logo-text">MahasiswaHub</span>
            </a>
            <div style="animation:gl-in .8s cubic-bezier(0.16,1,.3,1) .05s both;">
                <div class="gl-badge">
                    <div class="gl-badge-dot"></div>
                    Platform Komunitas Mahasiswa Indonesia
                </div>
                <h2 class="gl-headline">
                    Satu platform<br>
                    untuk semua<br>
                    <span class="serif">mahasiswa</span>.
                </h2>
                <p class="gl-subtext">
                    Temukan teman, berbagi ilmu, cari lowongan, dan bangun portofolio bersama ribuan mahasiswa aktif dari seluruh Indonesia.
                </p>
            </div>
            <div class="gl-features">
                @foreach([
                    ['📝', 'Tulis & baca <strong>artikel</strong> dari sesama mahasiswa'],
                    ['💼', 'Temukan <strong>lowongan magang</strong> & kerja terpercaya'],
                    ['🗂️', 'Bangun <strong>portofolio</strong> dan tunjukkan karyamu'],
                    ['🎓', '<strong>Direktori mahasiswa</strong> dari seluruh kampus'],
                ] as [$icon, $text])
                <div class="gl-feature">
                    <div class="gl-feature-icon">{{ $icon }}</div>
                    <span class="gl-feature-text">{!! $text !!}</span>
                </div>
                @endforeach
            </div>
        </div>
        {{-- Bottom social proof --}}
        <div class="gl-left-bot">
            <div class="gl-stats">
                <div class="gl-stat">
                    <div class="gl-stat-num">10K+</div>
                    <div class="gl-stat-label">Mahasiswa</div>
                </div>
                <div class="gl-stat">
                    <div class="gl-stat-num">500+</div>
                    <div class="gl-stat-label">Artikel</div>
                </div>
                <div class="gl-stat">
                    <div class="gl-stat-num">200+</div>
                    <div class="gl-stat-label">Lowongan</div>
                </div>
                <div class="gl-stat">
                    <div class="gl-stat-num">Free</div>
                    <div class="gl-stat-label">Selamanya</div>
                </div>
            </div>
            <p class="gl-disclaimer">Bergabung gratis. Tidak perlu kartu kredit.</p>
            <div class="gl-testi">
                <p class="gl-testi-text">"MahasiswaHub membantu saya menemukan magang impian dan membangun portofolio yang terlihat profesional hanya dalam beberapa minggu."</p>
                <div class="gl-testi-author">
                    <div class="gl-testi-ava">R</div>
                    <div>
                        <div class="gl-testi-name">Rifky A.</div>
                        <div class="gl-testi-role">Mahasiswa Teknik Informatika · Magang di Tokopedia</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ════ RIGHT — Form slot ════ --}}
    <div class="gl-right">
        <div class="gl-right-strip"></div>
        <div class="gl-right-inner">
            {{-- Mobile logo --}}
            <div class="gl-mobile-logo">
                <div class="gl-mobile-mark">M</div>
                <span class="gl-mobile-name">MahasiswaHub</span>
            </div>
            {{-- Injected slot (login / register / reset password form) --}}
            {{ $slot }}
            {{-- Back to home --}}
            <p class="gl-foot">
                <a href="/">← Kembali ke Beranda</a>
            </p>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>