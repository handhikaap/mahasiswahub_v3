<x-layouts title="Direktori Mahasiswa">

{{-- ============================================================
     🎨 ULTRA PREMIUM DESIGN SYSTEM — Direktori Mahasiswa v2
     ============================================================ --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap');

    :root {
        --ink: #0a0a0f;
        --ink-muted: #6b7280;
        --ink-faint: #9ca3af;
        --surface: #ffffff;
        --surface-2: #f8f9fc;
        --surface-3: #f0f2f8;
        --surface-4: #e8ebf4;
        --border: rgba(0, 0, 0, 0.06);
        --border-2: rgba(0, 0, 0, 0.10);
        --border-3: rgba(0, 0, 0, 0.16);
        --blue: #2563eb;
        --blue-l: #3b82f6;
        --blue-ll: #60a5fa;
        --cyan: #06b6d4;
        --violet: #7c3aed;
        --violet-l: #a78bfa;
        --emerald: #059669;
        --amber: #d97706;
        --rose: #e11d48;
        --radius-card: 24px;
        --radius-pill: 999px;
        --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.04);
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
        --shadow-md: 0 8px 32px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
        --shadow-lg: 0 20px 64px rgba(0, 0, 0, 0.10), 0 8px 24px rgba(0, 0, 0, 0.06);
        --shadow-xl: 0 40px 100px rgba(0, 0, 0, 0.12), 0 16px 40px rgba(0, 0, 0, 0.07);
        --shadow-blue: 0 12px 40px rgba(37, 99, 235, 0.30), 0 4px 12px rgba(37, 99, 235, 0.18);
        --shadow-violet: 0 12px 40px rgba(124, 58, 237, 0.30), 0 4px 12px rgba(124, 58, 237, 0.18);
    }

    *, *::before, *::after { box-sizing: border-box; }

    * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

    body {
        font-family: 'Inter', 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f6f7fc;
        color: var(--ink);
        letter-spacing: -0.012em;
        overflow-x: hidden;
    }

    /* ─── KEYFRAMES ─── */
    @keyframes heroReveal {
        from { opacity: 0; transform: translateY(28px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes floatA {
        0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
        33%       { transform: translate(40px, -30px) scale(1.06) rotate(3deg); }
        66%       { transform: translate(-25px, 20px) scale(0.96) rotate(-2deg); }
    }
    @keyframes floatB {
        0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
        40%       { transform: translate(-35px, 25px) scale(1.05) rotate(-3deg); }
        70%       { transform: translate(28px, -18px) scale(0.97) rotate(2deg); }
    }
    @keyframes floatC {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50%       { transform: translate(15px, -35px) scale(1.08); }
    }
    @keyframes gridDrift {
        0%   { background-position: 0 0; }
        100% { background-position: 80px 80px; }
    }
    @keyframes shimmer {
        0%   { background-position: -300% center; }
        100% { background-position: 300% center; }
    }
    @keyframes pulseRing {
        0%   { transform: scale(1); opacity: 0.6; }
        100% { transform: scale(1.8); opacity: 0; }
    }
    @keyframes gradShift {
        0%, 100% { background-position: 0% 50%; }
        50%       { background-position: 100% 50%; }
    }
    @keyframes scanLine {
        0%   { top: -5%; }
        100% { top: 105%; }
    }
    @keyframes borderGlow {
        0%, 100% { box-shadow: 0 0 0 1px rgba(37,99,235,0.15); }
        50%       { box-shadow: 0 0 0 2px rgba(37,99,235,0.35), 0 0 20px rgba(37,99,235,0.12); }
    }
    @keyframes countUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes cardReveal {
        from { opacity: 0; transform: translateY(24px) scale(0.96); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes tagSlide {
        from { opacity: 0; transform: translateX(-8px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes noiseMove {
        0%   { transform: translate(0, 0); }
        100% { transform: translate(-10%, -10%); }
    }

    /* ─── HERO ─── */
    .hero-wrap {
        background: linear-gradient(160deg, #040510 0%, #06060f 50%, #080916 100%);
        position: relative;
        overflow: hidden;
        color: #fff;
    }
    .hero-mesh {
        background-image:
            radial-gradient(ellipse 70% 60% at 15% 65%, rgba(37, 99, 235, 0.28) 0%, transparent 60%),
            radial-gradient(ellipse 55% 50% at 82% 18%, rgba(6, 182, 212, 0.22) 0%, transparent 55%),
            radial-gradient(ellipse 50% 55% at 58% 92%, rgba(124, 58, 237, 0.20) 0%, transparent 55%),
            radial-gradient(ellipse 35% 40% at 92% 70%, rgba(236, 72, 153, 0.12) 0%, transparent 50%);
    }
    .hero-grid {
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
        background-size: 80px 80px;
        animation: gridDrift 40s linear infinite;
    }
    .hero-noise {
        position: absolute;
        inset: 0;
        opacity: 0.025;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
        background-size: 200px 200px;
        animation: noiseMove 8s steps(10) infinite;
    }
    .hero-scan {
        position: absolute;
        left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent 0%, rgba(96, 165, 250, 0.4) 30%, rgba(96, 165, 250, 0.8) 50%, rgba(96, 165, 250, 0.4) 70%, transparent 100%);
        animation: scanLine 6s linear infinite;
        pointer-events: none;
    }
    .orb-a {
        position: absolute; border-radius: 50%;
        width: 600px; height: 600px;
        top: -150px; left: -100px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.22), transparent 70%);
        filter: blur(70px);
        animation: floatA 22s ease-in-out infinite;
        pointer-events: none;
    }
    .orb-b {
        position: absolute; border-radius: 50%;
        width: 500px; height: 500px;
        top: -80px; right: -80px;
        background: radial-gradient(circle, rgba(124, 58, 237, 0.20), transparent 70%);
        filter: blur(65px);
        animation: floatB 28s ease-in-out infinite;
        pointer-events: none;
    }
    .orb-c {
        position: absolute; border-radius: 50%;
        width: 350px; height: 350px;
        bottom: -30px; left: 40%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.18), transparent 70%);
        filter: blur(60px);
        animation: floatC 18s ease-in-out infinite;
        pointer-events: none;
    }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 10px;
        padding: 8px 18px; border-radius: 99px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.10);
        backdrop-filter: blur(16px) saturate(180%);
        font-size: 12px; font-weight: 500;
        letter-spacing: 0.04em; color: #94a3b8;
        margin-bottom: 28px;
    }
    .hero-badge-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #22d3ee;
        box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.20);
        position: relative;
    }
    .hero-badge-dot::before {
        content: '';
        position: absolute; inset: -4px;
        border-radius: 50%;
        border: 1px solid rgba(34, 211, 238, 0.35);
        animation: pulseRing 2s ease-out infinite;
    }
    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.03em;
        margin-bottom: 20px;
    }
    .hero-title-serif {
        font-family: 'Instrument Serif', Georgia, serif;
        font-style: italic;
        font-weight: 400;
        background: linear-gradient(135deg, #60a5fa 0%, #22d3ee 45%, #a78bfa 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradShift 5s ease infinite;
    }
    .hero-sub {
        font-size: 15px;
        line-height: 1.7;
        color: #64748b;
        max-width: 520px;
    }
    .hero-fade-bottom {
        position: absolute; bottom: 0; left: 0; right: 0;
        height: 120px;
        background: linear-gradient(to bottom, transparent, #f6f7fc);
        pointer-events: none;
    }

    /* ─── HERO STAT PILLS ─── */
    .hero-stats {
        display: flex; gap: 12px; flex-wrap: wrap;
        margin-top: 32px;
    }
    .hero-stat-pill {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 14px;
        backdrop-filter: blur(12px);
        transition: all 0.3s;
    }
    .hero-stat-pill:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(255, 255, 255, 0.16);
        transform: translateY(-2px);
    }
    .hero-stat-num {
        font-size: 20px; font-weight: 800;
        background: linear-gradient(135deg, #ffffff, #94a3b8);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        line-height: 1;
    }
    .hero-stat-label {
        font-size: 11.5px; color: #475569; font-weight: 500;
        letter-spacing: 0.02em;
    }
    .hero-stat-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
    }

    /* ─── CAMPUS FILTER STRIP ─── */
    .campus-strip {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 0 0 0 0;
        position: sticky;
        top: 64px; /* Matches navbar height (h-16) */
        z-index: 40; /* Lower than navbar's z-50 */
        box-shadow: 0 4px 24px rgba(0,0,0,0.05);
    }
    .campus-scroll {
        max-width: 1280px;
        margin: 0 auto;
        padding: 12px 24px;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .campus-scroll::-webkit-scrollbar { display: none; }
    .campus-label {
        font-size: 10.5px; font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--ink-faint);
        white-space: nowrap;
        padding-right: 8px;
        border-right: 1px solid var(--border-2);
        margin-right: 4px;
    }
    .chip {
        font-size: 12px; font-weight: 600;
        padding: 7px 16px;
        border-radius: var(--radius-pill);
        border: 1.5px solid var(--border-2);
        background: var(--surface);
        color: var(--ink-muted);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
        white-space: nowrap;
        cursor: pointer;
    }
    .chip:hover {
        border-color: var(--blue);
        color: var(--blue);
        background: rgba(37, 99, 235, 0.04);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .chip.active {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        border-color: transparent;
        color: #fff;
        box-shadow: var(--shadow-blue);
        transform: translateY(-1px);
    }
    .chip-count {
        font-size: 10px; font-weight: 700;
        padding: 2px 6px; border-radius: 99px;
        background: rgba(0,0,0,0.06);
        color: inherit;
    }
    .chip.active .chip-count {
        background: rgba(255,255,255,0.18);
    }

    /* ─── SEARCH & FILTER CARD ─── */
    .filter-wrap {
        background: var(--surface);
        border: 1.5px solid var(--border-2);
        border-radius: 28px;
        box-shadow: var(--shadow-md);
        padding: 28px 32px;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }
    .filter-wrap::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, #2563eb, #06b6d4, #7c3aed, #ec4899, #2563eb);
        background-size: 200% auto;
        animation: gradShift 4s linear infinite;
    }
    .filter-title {
        font-size: 11px; font-weight: 700;
        letter-spacing: 0.14em; text-transform: uppercase;
        color: var(--blue);
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 20px;
    }
    .input-group { position: relative; }
    .input-icon {
        position: absolute;
        left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--ink-faint);
        pointer-events: none;
    }
    .input-premium {
        width: 100%;
        border: 1.5px solid var(--border-2);
        background: var(--surface-2);
        border-radius: 16px;
        padding: 13px 16px 13px 42px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--ink);
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        outline: none;
        letter-spacing: -0.01em;
    }
    .input-premium.no-icon { padding-left: 16px; }
    .input-premium::placeholder { color: var(--ink-faint); }
    .input-premium:focus {
        border-color: var(--blue);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10), var(--shadow-sm);
    }
    .input-label {
        display: block;
        font-size: 11.5px; font-weight: 600;
        color: var(--ink-muted);
        margin-bottom: 8px;
        letter-spacing: 0.01em;
    }
    .btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, #1a46d6, #2563eb);
        color: #fff;
        border: none; cursor: pointer;
        border-radius: 16px;
        padding: 13px 24px;
        font-size: 13.5px; font-weight: 700;
        font-family: inherit;
        letter-spacing: -0.01em;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s;
        box-shadow: var(--shadow-blue), inset 0 1px 0 rgba(255,255,255,0.15);
        white-space: nowrap;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 20px 50px rgba(37,99,235,0.45), inset 0 1px 0 rgba(255,255,255,0.15); }
    .btn-primary:active { transform: translateY(-1px); }
    .btn-reset {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--surface-3);
        color: var(--ink-muted);
        border: 1.5px solid var(--border-2);
        cursor: pointer;
        border-radius: 16px;
        padding: 12px 20px;
        font-size: 13.5px; font-weight: 600;
        font-family: inherit;
        transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-reset:hover { background: var(--surface); border-color: var(--border-3); transform: translateY(-2px); box-shadow: var(--shadow-sm); }

    /* ─── RESULT COUNTER ─── */
    .result-badge {
        display: inline-flex; align-items: center; gap: 8px;
        font-size: 12.5px; color: var(--ink-muted);
        padding: 8px 16px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: 99px;
    }
    .result-badge strong { color: var(--ink); font-weight: 700; }

    /* ─── MINI STATS (kampus filter) ─── */
    .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
    .mini-stat {
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 22px;
        padding: 24px 20px;
        text-align: center;
        position: relative; overflow: hidden;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s, border-color 0.2s;
    }
    .mini-stat::before {
        content: ''; position: absolute;
        top: 0; left: 0; right: 0; height: 2px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .mini-stat:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .mini-stat:hover::before { opacity: 1; }
    .stat-icon-wrap {
        width: 48px; height: 48px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; margin: 0 auto 12px;
    }
    .mini-stat-num {
        font-size: 2.4rem; font-weight: 900;
        line-height: 1;
        letter-spacing: -0.04em;
        animation: countUp 0.6s ease forwards;
    }
    .mini-stat-label {
        font-size: 12px; font-weight: 600;
        color: var(--ink-muted);
        margin-top: 6px;
        letter-spacing: 0.02em;
    }

    /* ─── SECTION HEADER ─── */
    .section-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 24px;
    }
    .section-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: 0.14em; text-transform: uppercase;
        color: var(--blue);
        padding: 7px 16px;
        background: rgba(37, 99, 235, 0.07);
        border: 1px solid rgba(37, 99, 235, 0.14);
        border-radius: 99px;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .view-toggle { display: flex; gap: 4px; padding: 4px; background: var(--surface-3); border-radius: 12px; }
    .view-btn {
        width: 32px; height: 32px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        border: none; cursor: pointer; background: transparent;
        color: var(--ink-faint);
        transition: all 0.2s;
    }
    .view-btn.active { background: var(--surface); color: var(--blue); box-shadow: var(--shadow-xs); }

    /* ─── PROFILE CARD — PREMIUM v2 ─── */
    .profile-card {
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 24px;
        position: relative; overflow: hidden;
        transition:
            transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
            box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1),
            border-color 0.3s;
        text-decoration: none;
        display: flex; flex-direction: column;
        animation: cardReveal 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        will-change: transform;
    }
    /* Stagger animation */
    .profile-card:nth-child(1)  { animation-delay: 0ms; }
    .profile-card:nth-child(2)  { animation-delay: 50ms; }
    .profile-card:nth-child(3)  { animation-delay: 100ms; }
    .profile-card:nth-child(4)  { animation-delay: 150ms; }
    .profile-card:nth-child(5)  { animation-delay: 200ms; }
    .profile-card:nth-child(6)  { animation-delay: 250ms; }
    .profile-card:nth-child(7)  { animation-delay: 300ms; }
    .profile-card:nth-child(8)  { animation-delay: 350ms; }

    .profile-card:hover {
        transform: translateY(-10px) scale(1.01);
        box-shadow: var(--shadow-xl);
        border-color: rgba(37, 99, 235, 0.20);
        z-index: 2;
    }

    /* Top shimmer bar */
    .profile-card .card-shimmer {
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
        background-size: 200% auto;
        transform: scaleX(0); transform-origin: left;
        transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        z-index: 5;
    }
    .profile-card:hover .card-shimmer { transform: scaleX(1); }

    .card-header {
        height: 88px; position: relative;
        flex-shrink: 0;
    }
    .card-header-bg {
        position: absolute; inset: 0;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .profile-card:hover .card-header-bg { transform: scale(1.06); }

    /* Header pattern overlay */
    .card-header-pattern {
        position: absolute; inset: 0;
        opacity: 0.3;
        background-image:
            radial-gradient(circle at 20% 80%, rgba(255,255,255,0.4) 0%, transparent 40%),
            radial-gradient(circle at 80% 20%, rgba(255,255,255,0.3) 0%, transparent 40%);
    }
    .card-header-dots {
        position: absolute; inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.25) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: 0.5;
    }

    .card-avatar-wrap {
        position: absolute;
        bottom: -20px; left: 20px;
    }
    .card-avatar {
        width: 64px; height: 64px;
        border-radius: 18px;
        border: 3px solid var(--surface);
        box-shadow: 0 8px 24px rgba(0,0,0,0.16), 0 2px 8px rgba(0,0,0,0.10);
        object-fit: cover;
        display: flex; align-items: center; justify-content: center;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
        overflow: hidden;
    }
    .profile-card:hover .card-avatar {
        transform: scale(1.08) translateY(-2px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.20), 0 4px 12px rgba(0,0,0,0.12);
    }
    .card-avatar-initial {
        width: 64px; height: 64px;
        border-radius: 18px;
        border: 3px solid var(--surface);
        box-shadow: 0 8px 24px rgba(0,0,0,0.16);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; font-weight: 800; color: #fff;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
        flex-shrink: 0;
        letter-spacing: -0.02em;
    }
    .profile-card:hover .card-avatar-initial {
        transform: scale(1.08) translateY(-2px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.22), 0 4px 12px rgba(0,0,0,0.14);
    }

    .card-status-badge {
        position: absolute; bottom: 8px; right: 14px;
        font-size: 20px;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.25));
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .profile-card:hover .card-status-badge { transform: scale(1.2) rotate(-5deg); }

    .card-body { padding: 28px 20px 20px; flex: 1; display: flex; flex-direction: column; }

    .card-name {
        font-size: 15px; font-weight: 700;
        color: var(--ink); line-height: 1.3;
        letter-spacing: -0.02em;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        transition: color 0.2s;
        margin-bottom: 3px;
    }
    .profile-card:hover .card-name { color: var(--blue); }

    .card-prodi {
        font-size: 12px; color: var(--ink-muted);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        font-weight: 500;
    }
    .card-meta {
        margin-top: 12px;
        display: flex; flex-direction: column; gap: 5px;
    }
    .card-meta-item {
        display: flex; align-items: center; gap: 8px;
        font-size: 11.5px; color: var(--ink-muted);
    }
    .card-meta-icon {
        width: 22px; height: 22px; border-radius: 7px;
        background: var(--surface-3);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: var(--ink-faint);
    }
    .card-meta-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .card-footer {
        margin-top: 14px; padding-top: 14px;
        border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
        gap: 8px;
    }
    .status-chip {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 99px;
        font-size: 10.5px; font-weight: 700;
        letter-spacing: 0.04em; text-transform: uppercase;
    }
    .status-dot { width: 6px; height: 6px; border-radius: 50%; }

    .card-arrow {
        width: 30px; height: 30px; border-radius: 10px;
        background: var(--surface-3);
        display: flex; align-items: center; justify-content: center;
        color: var(--ink-faint);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        flex-shrink: 0;
    }
    .profile-card:hover .card-arrow {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #fff;
        transform: translate(2px, -2px) rotate(0deg);
        box-shadow: 0 6px 16px rgba(37,99,235,0.35);
    }

    /* ─── EMPTY STATE ─── */
    .empty-state {
        padding: 80px 20px;
        display: flex; flex-direction: column;
        align-items: center; text-align: center;
    }
    .empty-icon {
        width: 90px; height: 90px; border-radius: 28px;
        background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(124,58,237,0.08));
        border: 1.5px solid rgba(37,99,235,0.12);
        display: flex; align-items: center; justify-content: center;
        font-size: 40px; margin-bottom: 24px;
        animation: borderGlow 3s ease-in-out infinite;
    }
    .empty-title { font-size: 22px; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 10px; }
    .empty-sub { font-size: 14px; color: var(--ink-muted); max-width: 340px; line-height: 1.6; margin-bottom: 28px; }

    /* ─── PAGINATION ─── */
    nav[role="navigation"] .page-item .page-link,
    nav[role="navigation"] a,
    nav[role="navigation"] span {
        border-radius: 12px !important;
        font-size: 13px; font-weight: 700;
        padding: 9px 16px !important;
        border: 1.5px solid var(--border-2) !important;
        background: var(--surface) !important;
        color: var(--ink-muted) !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        text-decoration: none;
        display: inline-block;
        box-shadow: var(--shadow-xs) !important;
    }
    nav[role="navigation"] a:hover {
        border-color: var(--blue) !important;
        color: var(--blue) !important;
        transform: translateY(-3px) !important;
        box-shadow: var(--shadow-blue) !important;
    }
    nav[role="navigation"] span[aria-current="page"] {
        background: linear-gradient(135deg, #1d4ed8, #2563eb) !important;
        color: #fff !important;
        border-color: transparent !important;
        box-shadow: var(--shadow-blue) !important;
        transform: translateY(-2px) !important;
    }

    /* ─── REVEAL ─── */
    .reveal { opacity: 0; animation: heroReveal 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .reveal-1 { animation-delay: 0ms; }
    .reveal-2 { animation-delay: 80ms; }
    .reveal-3 { animation-delay: 160ms; }
    .reveal-4 { animation-delay: 240ms; }

    /* ─── MOBILE ─── */
    @media (max-width: 640px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .filter-wrap { padding: 20px 18px; }
        .hero-stats { gap: 8px; }
        .hero-stat-pill { padding: 8px 14px; }
    }

    /* ─── SCROLLBAR ─── */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--border-3); border-radius: 99px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--ink-faint); }
</style>

{{-- ══════════════════════════════════════════════════════
     🌌 HERO — Ultra Cinematic Dark
     ══════════════════════════════════════════════════════ --}}
<section class="hero-wrap">
    <div class="absolute inset-0 hero-mesh"></div>
    <div class="absolute inset-0 hero-grid opacity-60"></div>
    <div class="hero-noise"></div>
    <div class="hero-scan"></div>
    <div class="orb-a"></div>
    <div class="orb-b"></div>
    <div class="orb-c"></div>
    <div class="hero-fade-bottom"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-10 pt-20 pb-36">
        {{-- Badge --}}
        <div class="reveal reveal-1">
            <div class="hero-badge">
                <div class="hero-badge-dot"></div>
                <span>Komunitas Mahasiswa · Platform Direktori</span>
            </div>
        </div>

        {{-- Headline --}}
        <div class="reveal reveal-2">
            @isset($filterKampus)
                <div class="hero-title">
                    <span style="color:#334155;font-size:0.45em;font-weight:500;display:block;margin-bottom:10px;letter-spacing:0.06em;text-transform:uppercase;font-family:'Inter',sans-serif;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="display:inline-block;margin-top:-2px;margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> Kampus
                    </span>
                    <span class="hero-title-serif">{{ $filterKampus }}</span>
                </div>
            @else
                <h1 class="hero-title" style="color:#f8fafc;">
                    Direktori<br>
                    <span class="hero-title-serif">Mahasiswa</span>
                </h1>
            @endisset
        </div>

        {{-- Subtitle --}}
        <div class="reveal reveal-3">
            <p class="hero-sub">
                @isset($filterKampus)
                    Menampilkan seluruh mahasiswa dari kampus <strong style="color:#cbd5e1;">{{ $filterKampus }}</strong> ·
                    <a href="/mahasiswa" style="color:#60a5fa;text-decoration:none;font-weight:600;border-bottom:1px solid rgba(96,165,250,0.35);padding-bottom:1px;transition:border-color 0.2s;" onmouseover="this.style.borderColor='#60a5fa'" onmouseout="this.style.borderColor='rgba(96,165,250,0.35)'">Lihat semua →</a>
                @else
                    Temukan dan kenali sesama mahasiswa berdasarkan status, angkatan, dan kampus. Data selalu diperbarui secara real-time.
                @endisset
            </p>
        </div>

        {{-- Stat pills --}}
        @php $totalAll = \App\Models\User::where('role','user')->count(); @endphp
        <div class="hero-stats reveal reveal-4">
            <div class="hero-stat-pill">
                <div class="hero-stat-icon" style="background:rgba(37,99,235,0.18); color:#60a5fa;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <div class="hero-stat-num">{{ number_format($totalAll) }}</div>
                    <div class="hero-stat-label">Total Mahasiswa</div>
                </div>
            </div>
            <div class="hero-stat-pill">
                <div class="hero-stat-icon" style="background:rgba(5,150,105,0.18); color:#34d399;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <div class="hero-stat-num">{{ \App\Models\User::where('role','user')->where('status','Aktif')->count() }}</div>
                    <div class="hero-stat-label">Aktif</div>
                </div>
            </div>
            <div class="hero-stat-pill">
                <div class="hero-stat-icon" style="background:rgba(6,182,212,0.18); color:#22d3ee;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <div class="hero-stat-num">{{ \App\Models\User::where('role','user')->whereNotNull('kampus')->distinct('kampus')->count('kampus') }}</div>
                    <div class="hero-stat-label">Kampus</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════
     📌 STICKY CAMPUS FILTER STRIP
     ══════════════════════════════════════════════════════ --}}
@php
    $kampusList = $kampusList ?? \App\Models\User::where('role','user')->whereNotNull('kampus')->where('kampus','!=','')->distinct()->orderBy('kampus')->pluck('kampus');
@endphp
@if($kampusList->count() > 0)
<div class="campus-strip">
    <div class="campus-scroll">
        <span class="campus-label">Kampus</span>
        <a href="{{ request()->fullUrlWithQuery(['kampus' => null, 'page' => null]) }}"
           class="chip {{ !isset($filterKampus) && !request()->hasAny(['search','status','angkatan']) ? 'active' : '' }}">
            ✦ Semua
        </a>
        @foreach($kampusList as $kmp)
        <a href="{{ request()->fullUrlWithQuery(['kampus' => $kmp, 'page' => null]) }}"
           class="chip {{ (isset($filterKampus) && $filterKampus === $kmp) ? 'active' : '' }}">
            {{ $kmp }}
            <span class="chip-count">{{ \App\Models\User::where('role','user')->where('kampus',$kmp)->count() }}</span>
        </a>
        @endforeach
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════
     MAIN CONTENT
     ══════════════════════════════════════════════════════ --}}
<div class="max-w-7xl mx-auto px-6 lg:px-10 -mt-12 pb-24 relative z-10">

    {{-- ── Search & Filter ── --}}
    <form method="GET" action="/mahasiswa" class="filter-wrap">

        @if(isset($filterKampus))
            <input type="hidden" name="kampus" value="{{ $filterKampus }}">
        @endif

        <div class="filter-title">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
            Pencarian & Filter
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            {{-- Search --}}
            <div class="md:col-span-5">
                <label class="input-label">Cari Mahasiswa</label>
                <div class="input-group">
                    <div class="input-icon">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </div>
                    <input type="search" name="search" value="{{ request('search') }}"
                           placeholder="Nama, NIM, prodi, atau kampus…"
                           class="input-premium">
                </div>
            </div>

            {{-- Status --}}
            <div class="md:col-span-3">
                <label class="input-label">Status Mahasiswa</label>
                <div class="input-group">
                    <div class="input-icon">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>
                        </svg>
                    </div>
                    <select name="status" class="input-premium" style="cursor:pointer;appearance:none;">
                        <option value="">Semua Status</option>
                        @foreach(['Aktif'=>'📚 Aktif','Magang'=>'🏢 Magang','Bekerja'=>'💼 Bekerja','Alumni'=>'🎓 Alumni'] as $val=>$lbl)
                        <option value="{{ $val }}" @selected(request('status')===$val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Angkatan --}}
            <div class="md:col-span-2">
                <label class="input-label">Angkatan</label>
                <div class="input-group">
                    <div class="input-icon">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <select name="angkatan" class="input-premium" style="cursor:pointer;appearance:none;">
                        <option value="">Semua</option>
                        @foreach($angkatans as $a)
                        <option value="{{ $a }}" @selected(request('angkatan')===$a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Actions --}}
            <div class="md:col-span-2 flex flex-col justify-end gap-2">
                <label class="input-label opacity-0 select-none">Action</label>
                <button type="submit" class="btn-primary w-full justify-center">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    Cari
                </button>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="flex flex-wrap gap-3 items-center mt-5">
            @if(request()->hasAny(['search','status','angkatan']))
            <a href="/mahasiswa{{ isset($filterKampus) ? '?kampus='.urlencode($filterKampus) : '' }}" class="btn-reset">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M3 3l18 18M21 3L3 21"/>
                </svg>
                Hapus Filter
            </a>
            @endif

            @if($mahasiswas->total() > 0)
            <div class="result-badge ml-auto">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="12" cy="7" r="4"/><path d="M5.5 21a7 7 0 0113 0"/>
                </svg>
                <strong>{{ number_format($mahasiswas->total()) }}</strong> mahasiswa ditemukan
            </div>
            @endif
        </div>
    </form>

    {{-- ── Stat Grid (Kampus Filter) ── --}}
    @if(isset($filterKampus))
    @php $baseQ = \App\Models\User::where('role','user')->where('kampus',$filterKampus); @endphp
    <div class="stat-grid mb-8">
        @foreach([
            ['Aktif',   '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', '#1d4ed8', '#2563eb', 'rgba(37,99,235,0.08)',  'rgba(37,99,235,0.14)',  'linear-gradient(135deg,#2563eb,#06b6d4)'],
            ['Magang',  '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', '#b45309', '#d97706', 'rgba(217,119,6,0.08)',   'rgba(217,119,6,0.16)',  'linear-gradient(135deg,#d97706,#f59e0b)'],
            ['Bekerja', '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', '#065f46', '#059669', 'rgba(5,150,105,0.08)',   'rgba(5,150,105,0.14)',  'linear-gradient(135deg,#059669,#06b6d4)'],
            ['Alumni',  '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>', '#5b21b6', '#7c3aed', 'rgba(124,58,237,0.08)', 'rgba(124,58,237,0.16)', 'linear-gradient(135deg,#7c3aed,#ec4899)'],
        ] as [$s, $icon, $dark, $accent, $bg, $border, $grad])
        @php $cnt = (clone $baseQ)->where('status',$s)->count(); @endphp
        <div class="mini-stat" style="border-color:{{ $border }};">
            <style>.mini-stat:hover[data-s="{{ $s }}"]::before{background:{{ $grad }};}</style>
            <div class="stat-icon-wrap" style="background:{{ $bg }};color:{{ $accent }};">{!! $icon !!}</div>
            <div class="mini-stat-num" style="color:{{ $accent }};">{{ $cnt }}</div>
            <div class="mini-stat-label">{{ $s }}</div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Section Header ── --}}
    <div class="section-header">
        <span class="section-label">
            <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4"/><path d="M5.5 21a7 7 0 0113 0"/>
            </svg>
            {{ $mahasiswas->count() > 0 ? number_format($mahasiswas->total()).' Mahasiswa' : 'Direktori' }}
        </span>

        {{-- View toggle (decorative — state handled by JS if needed) --}}
        <div class="view-toggle">
            <button type="button" class="view-btn active" title="Grid view">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <rect x="1" y="1" width="6" height="6" rx="1.5"/><rect x="9" y="1" width="6" height="6" rx="1.5"/>
                    <rect x="1" y="9" width="6" height="6" rx="1.5"/><rect x="9" y="9" width="6" height="6" rx="1.5"/>
                </svg>
            </button>
            <button type="button" class="view-btn" title="List view">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <rect x="1" y="2" width="14" height="2.5" rx="1.25"/><rect x="1" y="6.75" width="14" height="2.5" rx="1.25"/><rect x="1" y="11.5" width="14" height="2.5" rx="1.25"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         🃏 STUDENT GRID
         ══════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        @forelse($mahasiswas as $mhs)

        @php
            /* colour palette per user id — 5 themes */
            $palettes = [
                ['bg' => 'linear-gradient(135deg,#dbeafe 0%,#cffafe 100%)', 'av' => 'linear-gradient(135deg,#3b82f6,#06b6d4)', 'bar' => 'linear-gradient(90deg,#2563eb,#06b6d4,#7c3aed)'],
                ['bg' => 'linear-gradient(135deg,#ede9fe 0%,#fce7f3 100%)', 'av' => 'linear-gradient(135deg,#7c3aed,#ec4899)',   'bar' => 'linear-gradient(90deg,#7c3aed,#ec4899,#f59e0b)'],
                ['bg' => 'linear-gradient(135deg,#d1fae5 0%,#cffafe 100%)', 'av' => 'linear-gradient(135deg,#059669,#06b6d4)',   'bar' => 'linear-gradient(90deg,#059669,#06b6d4,#2563eb)'],
                ['bg' => 'linear-gradient(135deg,#fef3c7 0%,#fde68a 100%)', 'av' => 'linear-gradient(135deg,#d97706,#ef4444)',   'bar' => 'linear-gradient(90deg,#d97706,#ef4444,#ec4899)'],
                ['bg' => 'linear-gradient(135deg,#fce7f3 0%,#ede9fe 100%)', 'av' => 'linear-gradient(135deg,#ec4899,#8b5cf6)',   'bar' => 'linear-gradient(90deg,#ec4899,#8b5cf6,#06b6d4)'],
            ];
            $pal = $palettes[$mhs->id % 5];
        @endphp

        <a href="/mahasiswa/{{ $mhs->username }}" class="profile-card group">
            {{-- Shimmer bar --}}
            <div class="card-shimmer" style="background:{{ $pal['bar'] }};"></div>

            {{-- Card Header --}}
           <div class="card-header">
    <div class="card-header-bg" style="background:{{ $pal['bg'] }};"></div>
    <div class="card-header-pattern"></div>
    <div class="card-header-dots"></div>


                {{-- Avatar --}}
                <div class="card-avatar-wrap">
                    @if($mhs->avatar)
                        <img src="{{ asset($mhs->avatar) }}"
                             class="card-avatar"
                             alt="{{ $mhs->name }}">
                    @else
                        <div class="card-avatar-initial" style="background:{{ $pal['av'] }};">
                            {{ strtoupper(substr($mhs->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                {{-- Status emoji removed --}}
            </div>

            {{-- Card Body --}}
            <div class="card-body">
                <div class="card-name">{{ $mhs->name }}</div>
                <div class="card-prodi">{{ $mhs->prodi ?? 'Mahasiswa' }}</div>

                <div class="card-meta">
                    @if($mhs->kampus && !isset($filterKampus))
                    <div class="card-meta-item">
                        <div class="card-meta-icon">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M3 21h18M5 21V7l8-4 8 4v14"/>
                            </svg>
                        </div>
                        <span class="card-meta-text">{{ Str::limit($mhs->kampus, 26) }}</span>
                    </div>
                    @endif

                    @if($mhs->angkatan)
                    <div class="card-meta-item">
                        <div class="card-meta-icon">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <span class="card-meta-text">Angkatan {{ $mhs->angkatan }}</span>
                    </div>
                    @endif

                    @if($mhs->tempat_magang && $mhs->status === 'Magang')
                    <div class="card-meta-item">
                        <div class="card-meta-icon">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                            </svg>
                        </div>
                        <span class="card-meta-text">{{ Str::limit($mhs->tempat_magang, 22) }}</span>
                    </div>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="card-footer">
                    <span class="status-chip {{ $mhs->status_color }}">
                        <span class="status-dot" style="background:currentColor;"></span>
                        {{ $mhs->status ?? 'Aktif' }}
                    </span>

                    <div class="card-arrow">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M7 17L17 7M7 7h10v10"/>
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        @empty

        {{-- ── Empty State ── --}}
        <div class="col-span-full">
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/></svg>
                </div>
                <h3 class="empty-title">Mahasiswa tidak ditemukan</h3>
                <p class="empty-sub">
                    Tidak ada mahasiswa yang cocok dengan filter yang kamu pilih.<br>
                    Coba ubah kata kunci atau reset filter.
                </p>
                <a href="/mahasiswa"
                   class="btn-primary" style="text-decoration:none;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M3 3l18 18M21 3L3 21"/>
                    </svg>
                    Reset Pencarian
                </a>
            </div>
        </div>

        @endforelse
    </div>

    {{-- ── Pagination ── --}}
    @if($mahasiswas->hasPages())
    <div class="mt-14 flex justify-center">
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            {{ $mahasiswas->links() }}
        </div>
    </div>
    @endif

</div>

</x-layouts>