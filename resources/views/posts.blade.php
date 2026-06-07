<x-layouts title="Artikel Mahasiswa">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Instrument+Serif:ital@0;1&display=swap');
/* ══════════════════════════════════════════════════════════
   DESIGN SYSTEM — 2026 Premium · Linear × Vercel × Stripe
══════════════════════════════════════════════════════════ */
:root {
    /* Core palette */
    --void:       #020408;
    --navy-950:   #050b18;
    --navy-900:   #080f20;
    --navy-800:   #0c1628;
    --navy-700:   #0f1d35;
    --navy-600:   #142244;
    /* Body */
    --bg:         #f8f9fc;
    --bg-subtle:  #f2f4f9;
    --bg-muted:   #ebeef6;
    /* Surface */
    --surface:    #ffffff;
    --surface-2:  #fafbfe;
    --surface-3:  #f5f7fc;
    /* Borders */
    --border:     rgba(10, 18, 40, 0.06);
    --border-md:  rgba(10, 18, 40, 0.09);
    --border-lg:  rgba(10, 18, 40, 0.13);
    /* Ink */
    --ink:        #0a0f1e;
    --ink-2:      #1a2540;
    --ink-3:      #2d3a57;
    --muted:      #5c6b8a;
    --subtle:     #8b98b4;
    --faint:      #aab5cc;
    /* Brand */
    --blue:       #2563eb;
    --blue-dark:  #1d4ed8;
    --blue-light: #3b82f6;
    --blue-glow:  rgba(37, 99, 235, 0.18);
    --blue-ring:  rgba(37, 99, 235, 0.12);
    --cyan:       #06b6d4;
    --cyan-2:     #22d3ee;
    --violet:     #7c3aed;
    --violet-2:   #8b5cf6;
    --emerald:    #10b981;
    --amber:      #f59e0b;
    --rose:       #f43f5e;
    /* Shadows — Stripe-level refinement */
    --sh-xs:  0 1px 2px rgba(10,18,40,0.04);
    --sh-sm:  0 1px 3px rgba(10,18,40,0.05), 0 1px 2px rgba(10,18,40,0.03);
    --sh-md:  0 4px 12px rgba(10,18,40,0.06), 0 2px 4px rgba(10,18,40,0.04);
    --sh-lg:  0 8px 24px rgba(10,18,40,0.08), 0 3px 8px rgba(10,18,40,0.04);
    --sh-xl:  0 16px 48px rgba(10,18,40,0.10), 0 6px 16px rgba(10,18,40,0.05);
    --sh-2xl: 0 24px 64px rgba(10,18,40,0.12), 0 8px 24px rgba(10,18,40,0.06);
    --sh-blue: 0 4px 16px rgba(37,99,235,0.22), 0 2px 6px rgba(37,99,235,0.14);
    /* Radius */
    --r-xs:   6px;
    --r-sm:   10px;
    --r-md:   14px;
    --r-lg:   18px;
    --r-xl:   22px;
    --r-2xl:  28px;
    --r-3xl:  36px;
    /* Motion */
    --ease:    cubic-bezier(0.16, 1, 0.3, 1);
    --ease-in: cubic-bezier(0.4, 0, 1, 1);
    --spring:  cubic-bezier(0.34, 1.56, 0.64, 1);
    --t-fast:  0.15s;
    --t:       0.22s;
    --t-slow:  0.38s;
    --t-xslow: 0.55s;
}
/* ── Scoped box-sizing — hanya untuk elemen halaman ini ── */
/* TIDAK menggunakan * reset global agar navbar & footer tidak rusak */
.hero *, .hero *::before, .hero *::after,
.page-body *, .page-body *::before, .page-body *::after,
.command-bar *, .command-bar *::before, .command-bar *::after {
    box-sizing: border-box;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
/* Font untuk elemen halaman ini saja */
.hero, .page-body, .command-bar {
    font-family: 'Inter', -apple-system, system-ui, sans-serif;
}
/* ── Keyframes ────────────────────────────────────────── */
@keyframes orb-drift-a {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33%      { transform: translate(60px, -40px) scale(1.08); }
    66%      { transform: translate(-30px, 25px) scale(0.95); }
}
@keyframes orb-drift-b {
    0%, 100% { transform: translate(0, 0) scale(1); }
    40%      { transform: translate(-50px, 30px) scale(1.06); }
    75%      { transform: translate(40px, -20px) scale(0.97); }
}
@keyframes orb-drift-c {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    50%      { transform: translate(30px, 40px) rotate(180deg); }
}
@keyframes beacon-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%      { opacity: 0.35; transform: scale(0.85); }
}
@keyframes beacon-ring {
    0%   { transform: scale(0.8); opacity: 0.6; }
    100% { transform: scale(2.4); opacity: 0; }
}
@keyframes fade-up {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fade-in {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes slide-in-right {
    from { opacity: 0; transform: translateX(20px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes float-up {
    0%   { transform: translateY(0) translateX(0); opacity: 0; }
    10%  { opacity: 0.6; }
    90%  { opacity: 0.2; }
    100% { transform: translateY(-110px) translateX(15px); opacity: 0; }
}
@keyframes gradient-shift {
    0%, 100% { background-position: 0% 50%; }
    50%       { background-position: 100% 50%; }
}
@keyframes scan-line {
    0%   { transform: translateY(-100%); }
    100% { transform: translateY(calc(100% + 600px)); }
}
@keyframes noise-scroll {
    0%   { transform: translateX(0) translateY(0); }
    100% { transform: translateX(-40px) translateY(-40px); }
}
@keyframes shimmer {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
@keyframes card-reveal {
    from { opacity: 0; transform: translateY(20px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
/* ── Scroll Reveal ────────────────────────────────────── */
.sr {
    opacity: 0;
    transform: translateY(24px);
    transition:
        opacity 0.65s var(--ease),
        transform 0.65s var(--ease);
}
.sr.visible { opacity: 1; transform: none; }
.sr-delay-1 { transition-delay: 0.08s; }
.sr-delay-2 { transition-delay: 0.16s; }
.sr-delay-3 { transition-delay: 0.24s; }
/* ══════════════════════════════════════════════════════
   HERO — Deep cosmic navy, precision grid
══════════════════════════════════════════════════════ */
.hero {
    background: var(--navy-900);
    position: relative;
    overflow: hidden;
    padding: 72px 0 108px;
}
/* Noise texture overlay */
.hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    background-size: 160px 160px;
    opacity: 0.5;
    pointer-events: none;
    animation: noise-scroll 8s linear infinite;
}
/* Precision grid — Linear-style */
.hero-grid {
    position: absolute; inset: 0;
    pointer-events: none;
    background-image:
        linear-gradient(rgba(148, 163, 230, 0.055) 1px, transparent 1px),
        linear-gradient(90deg, rgba(148, 163, 230, 0.055) 1px, transparent 1px);
    background-size: 52px 52px;
    mask-image: radial-gradient(ellipse 90% 85% at 50% 45%, black 15%, transparent 100%);
}
/* Dot matrix accent — Vercel-style */
.hero-dots {
    position: absolute; inset: 0; pointer-events: none;
    background-image: radial-gradient(rgba(148,163,230,0.12) 1px, transparent 1px);
    background-size: 26px 26px;
    background-position: 13px 13px;
    mask-image: radial-gradient(ellipse 60% 50% at 50% 0%, black, transparent);
    opacity: 0.5;
}
/* Atmospheric orbs */
.orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; filter: blur(80px);
    will-change: transform;
}
.orb-1 {
    width: 700px; height: 700px;
    top: -280px; left: -180px;
    background: radial-gradient(circle at 35% 40%,
        rgba(37, 99, 235, 0.22) 0%,
        rgba(124, 58, 237, 0.08) 50%,
        transparent 70%);
    animation: orb-drift-a 22s ease-in-out infinite;
}
.orb-2 {
    width: 560px; height: 560px;
    top: -100px; right: -150px;
    background: radial-gradient(circle at 60% 35%,
        rgba(6, 182, 212, 0.16) 0%,
        rgba(37, 99, 235, 0.08) 50%,
        transparent 70%);
    animation: orb-drift-b 28s ease-in-out infinite;
}
.orb-3 {
    width: 400px; height: 400px;
    bottom: -100px; left: 35%;
    background: radial-gradient(circle,
        rgba(124, 58, 237, 0.12) 0%,
        transparent 65%);
    animation: orb-drift-c 35s ease-in-out infinite;
}
/* Scan line — cinematic */
.hero-scan {
    position: absolute; left: 0; right: 0; height: 160px;
    background: linear-gradient(to bottom,
        transparent 0%,
        rgba(148, 163, 255, 0.025) 50%,
        transparent 100%);
    animation: scan-line 12s linear infinite;
    pointer-events: none;
    top: 0;
}
/* Hero → page fade */
.hero-fade {
    position: absolute; bottom: 0; left: 0; right: 0;
    height: 120px;
    background: linear-gradient(to bottom, transparent, var(--bg));
    z-index: 8; pointer-events: none;
}
/* ── Hero Inner ── */
.hero-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 40px;
    position: relative;
    z-index: 10;
}
@media (max-width: 768px) {
    .hero-inner { padding: 0 20px; }
    .hero { padding: 56px 0 88px; }
}
/* Back link */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: rgba(255,255,255,0.38);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    letter-spacing: 0.01em;
    margin-bottom: 24px;
    padding: 5px 0;
    transition: color var(--t) var(--ease);
}
.back-link svg { transition: transform var(--t) var(--ease); }
.back-link:hover { color: rgba(255,255,255,0.75); }
.back-link:hover svg { transform: translateX(-3px); }
/* Status badge */
.h-status {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 6px 14px 6px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.09);
    backdrop-filter: blur(20px);
    font-size: 11.5px;
    font-weight: 600;
    color: rgba(255,255,255,0.55);
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 28px;
    animation: fade-in 0.8s var(--ease) 0.05s both;
}
.h-status-beacon {
    position: relative;
    width: 8px; height: 8px;
    display: flex; align-items: center; justify-content: center;
}
.h-status-beacon::before {
    content: '';
    position: absolute;
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--cyan-2);
    box-shadow: 0 0 8px rgba(34, 211, 238, 0.9);
    animation: beacon-pulse 2.4s ease-in-out infinite;
    z-index: 1;
}
.h-status-beacon::after {
    content: '';
    position: absolute;
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--cyan-2);
    animation: beacon-ring 2.4s ease-out infinite;
}
/* Hero headline */
.h-headline {
    font-size: clamp(2.4rem, 5.8vw, 4.2rem);
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.06;
    color: rgba(255, 255, 255, 0.95);
    margin: 0 0 20px;
    animation: fade-up 0.8s var(--ease) 0.12s both;
}
.h-headline-serif {
    font-family: 'Instrument Serif', Georgia, serif;
    font-style: italic;
    font-weight: 400;
    letter-spacing: -0.02em;
    background: linear-gradient(125deg,
        #93c5fd 0%,
        #60a5fa 25%,
        var(--cyan-2) 55%,
        #a78bfa 85%,
        #93c5fd 100%);
    background-size: 300% 300%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradient-shift 6s ease infinite;
}
/* Hero subtext */
.h-desc {
    color: rgba(255, 255, 255, 0.38);
    font-size: 0.96rem;
    line-height: 1.75;
    max-width: 440px;
    font-weight: 400;
    animation: fade-up 0.8s var(--ease) 0.2s both;
}
/* Category filter pill row in hero */
.h-cats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 28px;
    animation: fade-up 0.8s var(--ease) 0.28s both;
}
.h-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.09);
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    transition: all var(--t) var(--ease);
    letter-spacing: 0.01em;
    backdrop-filter: blur(8px);
}
.h-cat-pill:hover {
    background: rgba(255,255,255,0.11);
    border-color: rgba(255,255,255,0.18);
    color: rgba(255,255,255,0.85);
    transform: translateY(-1px);
}
.h-cat-pill.active {
    background: rgba(37, 99, 235, 0.25);
    border-color: rgba(37, 99, 235, 0.45);
    color: #93c5fd;
}
/* ── Floating stat strip inside hero ── */
.hero-stats {
    display: flex;
    gap: 0;
    margin-top: 40px;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: var(--r-lg);
    background: rgba(255,255,255,0.03);
    backdrop-filter: blur(24px);
    overflow: hidden;
    max-width: 420px;
    animation: fade-up 0.8s var(--ease) 0.36s both;
}
.h-stat {
    flex: 1;
    padding: 16px 20px;
    border-right: 1px solid rgba(255,255,255,0.06);
    text-align: center;
}
.h-stat:last-child { border-right: none; }
.h-stat-val {
    font-size: 1.35rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.03em;
    line-height: 1;
    margin-bottom: 4px;
}
.h-stat-lbl {
    font-size: 10.5px;
    font-weight: 600;
    color: rgba(255,255,255,0.32);
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
/* ══════════════════════════════════════════════════════
   MAIN CONTENT WRAPPER
══════════════════════════════════════════════════════ */
.page-body {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 40px 100px;
    /* Background diset di page-wrapper, bukan di body global */
}
@media (max-width: 768px) { .page-body { padding: 0 20px 80px; } }
/* ══════════════════════════════════════════════════════
   FILTER COMMAND BAR — Vercel command palette aesthetic
══════════════════════════════════════════════════════ */
.command-bar {
    background: var(--surface);
    border: 1px solid var(--border-md);
    border-radius: var(--r-2xl);
    box-shadow: var(--sh-xl),
                0 0 0 1px rgba(255,255,255,0.5) inset;
    margin-top: -60px;
    position: relative;
    z-index: 20;
    overflow: hidden;
}
/* Inner shimmer stripe */
.command-bar::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg,
        transparent 0%,
        rgba(37, 99, 235, 0.4) 35%,
        rgba(6, 182, 212, 0.3) 65%,
        transparent 100%);
}
.command-bar-inner {
    padding: 28px 32px;
}
@media (max-width: 768px) {
    .command-bar-inner { padding: 20px 20px; }
}
/* Command bar top row label */
.cb-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.cb-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--subtle);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    display: flex; align-items: center; gap: 6px;
}
.cb-title::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--blue);
    box-shadow: 0 0 6px rgba(37,99,235,0.6);
}
/* Form grid */
.cb-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 12px;
    align-items: end;
}
@media (max-width: 900px) {
    .cb-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
}
@media (max-width: 560px) {
    .cb-grid { grid-template-columns: 1fr; }
}
/* Field group */
.cb-field { display: flex; flex-direction: column; gap: 6px; }
.cb-label {
    font-size: 10.5px;
    font-weight: 700;
    color: var(--subtle);
    text-transform: uppercase;
    letter-spacing: 0.07em;
}
/* Input */
.cb-input {
    width: 100%;
    height: 40px;
    background: var(--bg-subtle);
    border: 1.5px solid var(--border-md);
    border-radius: var(--r-md);
    padding: 0 14px;
    font-size: 13.5px;
    color: var(--ink);
    font-family: inherit;
    font-weight: 500;
    transition:
        border-color var(--t) var(--ease),
        background var(--t) var(--ease),
        box-shadow var(--t) var(--ease);
    outline: none;
    appearance: none;
}
.cb-input:focus {
    border-color: var(--blue);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--blue-ring), var(--sh-sm);
}
.cb-input::placeholder { color: var(--faint); font-weight: 400; }
/* Search with icon */
.cb-search-wrap { position: relative; }
.cb-search-icon {
    position: absolute;
    left: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--subtle);
    pointer-events: none;
    transition: color var(--t);
}
.cb-search-wrap:focus-within .cb-search-icon { color: var(--blue); }
.cb-search-wrap .cb-input { padding-left: 38px; }
/* Select arrow */
.cb-select-wrap { position: relative; }
.cb-select-arrow {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--subtle); pointer-events: none;
}
/* Action buttons column */
.cb-actions { display: flex; gap: 8px; }
/* Primary button */
.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 40px;
    padding: 0 20px;
    border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue-light) 100%);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    font-family: inherit;
    border: none;
    cursor: pointer;
    white-space: nowrap;
    text-decoration: none;
    box-shadow: var(--sh-blue), inset 0 1px 0 rgba(255,255,255,0.15);
    transition:
        transform var(--t-slow) var(--spring),
        box-shadow var(--t) var(--ease);
    position: relative;
    overflow: hidden;
}
.btn-primary::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 50%);
}
.btn-primary:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 8px 28px rgba(37,99,235,0.38), 0 2px 8px rgba(37,99,235,0.22);
}
.btn-primary:active { transform: translateY(0) scale(0.99); }
/* Ghost button */
.btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 40px;
    padding: 0 16px;
    border-radius: var(--r-md);
    background: var(--bg-subtle);
    border: 1.5px solid var(--border-md);
    color: var(--muted);
    font-size: 13px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    text-decoration: none;
    transition: all var(--t) var(--ease);
    white-space: nowrap;
}
.btn-ghost:hover {
    background: var(--surface);
    border-color: rgba(37,99,235,0.2);
    color: var(--blue);
    transform: translateY(-1px);
}
/* Dark button */
.btn-dark {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 40px;
    padding: 0 18px;
    border-radius: var(--r-md);
    background: var(--navy-900);
    border: 1px solid rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.8);
    font-size: 13px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    text-decoration: none;
    box-shadow: var(--sh-md);
    transition: all var(--t) var(--ease);
}
.btn-dark:hover {
    background: var(--navy-700);
    border-color: rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.95);
    transform: translateY(-1px);
    box-shadow: var(--sh-lg);
}
/* Command bar bottom row */
.cb-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding-top: 18px;
    margin-top: 18px;
    border-top: 1px solid var(--border);
}
/* Active filter chips */
.chip-group { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.chip-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--subtle);
    margin-right: 4px;
}
.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px 4px 10px;
    border-radius: 999px;
    background: rgba(37,99,235,0.06);
    border: 1px solid rgba(37,99,235,0.14);
    color: var(--blue);
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.01em;
}
.filter-chip svg { opacity: 0.7; }
/* ══════════════════════════════════════════════════════
   RESULTS BAR
══════════════════════════════════════════════════════ */
.results-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 28px 0 20px;
    gap: 12px;
    flex-wrap: wrap;
}
.results-count {
    font-size: 13px;
    color: var(--muted);
    font-weight: 500;
    letter-spacing: -0.01em;
}
.results-count strong {
    color: var(--ink);
    font-weight: 700;
}
.results-sort-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(245, 158, 11, 0.08);
    border: 1px solid rgba(245, 158, 11, 0.2);
    color: #b45309;
    font-size: 11.5px;
    font-weight: 700;
}
/* View controls */
.view-controls {
    display: flex;
    gap: 2px;
    padding: 3px;
    background: var(--bg-muted);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
}
.view-btn {
    width: 30px; height: 28px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 7px;
    border: none; cursor: pointer;
    background: transparent;
    color: var(--subtle);
    transition: all var(--t);
}
.view-btn.active {
    background: var(--surface);
    color: var(--ink);
    box-shadow: var(--sh-xs);
}
/* ══════════════════════════════════════════════════════
   ARTICLE GRID
══════════════════════════════════════════════════════ */
.articles-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
@media (max-width: 1024px) { .articles-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .articles-grid { grid-template-columns: 1fr; } }
/* ── Article Card ─────────────────────────────────── */
.a-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--sh-sm);
    opacity: 0;
    position: relative;
    transition:
        transform var(--t-slow) var(--spring),
        box-shadow var(--t-slow) var(--ease),
        border-color var(--t) var(--ease),
        opacity 0.55s var(--ease);
    will-change: transform, box-shadow;
}
.a-card.revealed { opacity: 1; }
.a-card:hover {
    transform: translateY(-6px) scale(1.005);
    box-shadow: var(--sh-xl), 0 0 0 1px rgba(37,99,235,0.06);
    border-color: rgba(37,99,235,0.1);
}
/* Corner accent on hover */
.a-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg,
        transparent 0%,
        rgba(37,99,235,0.5) 40%,
        rgba(6,182,212,0.4) 60%,
        transparent 100%);
    opacity: 0;
    transition: opacity var(--t) var(--ease);
}
.a-card:hover::after { opacity: 1; }
/* ── Card image ── */
.a-img-shell {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: var(--bg-muted);
    flex-shrink: 0;
    display: block;
    text-decoration: none;
}
.a-img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.65s var(--ease);
    will-change: transform;
}
.a-card:hover .a-img { transform: scale(1.07); }
/* Placeholder art */
.a-placeholder {
    width: 100%; height: 100%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 8px;
    position: relative;
    overflow: hidden;
}
.a-placeholder-bg {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, var(--bg-muted) 0%, #e2e8f8 100%);
}
.a-placeholder-pattern {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(37,99,235,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(37,99,235,0.04) 1px, transparent 1px);
    background-size: 24px 24px;
}
.a-placeholder-icon {
    position: relative; z-index: 1;
    font-size: 2rem;
    filter: grayscale(0.2);
    transition: transform 0.5s var(--spring);
}
.a-card:hover .a-placeholder-icon { transform: scale(1.15) rotate(-3deg); }
/* Image overlay gradient */
.a-img-shell::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(
        to bottom,
        transparent 50%,
        rgba(10, 15, 40, 0.4) 100%
    );
    opacity: 0;
    transition: opacity var(--t-slow) var(--ease);
}
.a-card:hover .a-img-shell::after { opacity: 1; }
/* Category tag */
.a-cat {
    position: absolute; top: 12px; left: 12px; z-index: 3;
    font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.7);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    color: var(--ink-3);
}
/* Photo count */
.a-photo-count {
    position: absolute; top: 12px; right: 12px; z-index: 3;
    display: flex; align-items: center; gap: 4px;
    background: rgba(5, 11, 24, 0.6);
    backdrop-filter: blur(8px);
    color: rgba(255,255,255,0.9);
    font-size: 11px; font-weight: 600;
    padding: 4px 9px;
    border-radius: var(--r-xs);
    border: 1px solid rgba(255,255,255,0.1);
}
/* ── Card body ── */
.a-body {
    padding: 20px 22px;
    display: flex; flex-direction: column;
    flex: 1;
    gap: 0;
}
.a-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.a-time {
    font-size: 11.5px;
    color: var(--subtle);
    font-weight: 500;
    letter-spacing: -0.01em;
}
.a-metrics {
    display: flex; align-items: center; gap: 10px;
}
.a-metric {
    display: flex; align-items: center; gap: 3px;
    font-size: 11.5px; color: var(--subtle); font-weight: 500;
}
.a-metric.hearts { color: #f43f5e; }
.a-metric.hearts svg { stroke: currentColor; }
/* Title */
.a-title {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.45;
    letter-spacing: -0.02em;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 9px;
    transition: color var(--t-fast);
}
.a-title:hover { color: var(--blue); }
/* Excerpt */
.a-excerpt {
    font-size: 13px;
    color: var(--muted);
    line-height: 1.7;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 18px;
    font-weight: 400;
}
/* Footer */
.a-footer {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-top: 16px;
    border-top: 1px solid var(--border);
    margin-top: auto;
}
.a-author {
    display: flex; align-items: center; gap: 9px;
    flex: 1; min-width: 0;
    text-decoration: none;
}
.a-avatar {
    width: 30px; height: 30px;
    border-radius: 9px;
    object-fit: cover;
    border: 1.5px solid var(--border-md);
    flex-shrink: 0;
    transition: border-color var(--t);
}
.a-author:hover .a-avatar { border-color: var(--blue); }
.a-author-name {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ink-3);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: color var(--t);
}
.a-author:hover .a-author-name { color: var(--blue); }
/* Read button */
.a-read-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
    padding: 6px 13px;
    border-radius: 9px;
    background: rgba(37,99,235,0.06);
    border: 1px solid rgba(37,99,235,0.12);
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    letter-spacing: 0.01em;
    transition:
        background var(--t),
        border-color var(--t),
        color var(--t),
        transform var(--t-slow) var(--spring);
}
.a-read-btn:hover {
    background: var(--blue);
    border-color: var(--blue);
    color: #fff;
    transform: scale(1.05);
}
.a-read-btn svg { transition: transform var(--t) var(--ease); }
.a-read-btn:hover svg { transform: translateX(2px); }
/* ── Featured card (first card special treatment) ── */
.a-card.featured {
    grid-column: 1 / -1;
    flex-direction: row;
    min-height: 280px;
}
.a-card.featured .a-img-shell {
    width: 420px;
    height: auto;
    min-height: 280px;
    flex-shrink: 0;
    border-radius: 0;
}
.a-card.featured .a-body { padding: 28px 32px; justify-content: center; }
.a-card.featured .a-title { font-size: 1.3rem; -webkit-line-clamp: 3; }
.a-card.featured .a-excerpt { -webkit-line-clamp: 3; }
@media (max-width: 900px) {
    .a-card.featured {
        flex-direction: column;
        grid-column: auto;
    }
    .a-card.featured .a-img-shell {
        width: 100%;
        height: 200px;
        min-height: 200px;
    }
    .a-card.featured .a-body { padding: 20px 22px; }
    .a-card.featured .a-title { font-size: 1rem; }
}
/* Featured badge */
.featured-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(37,99,235,0.1), rgba(6,182,212,0.08));
    border: 1px solid rgba(37,99,235,0.16);
    color: var(--blue);
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 12px;
    width: fit-content;
}
/* ══════════════════════════════════════════════════════
   EMPTY STATE — refined
══════════════════════════════════════════════════════ */
.empty-shell {
    grid-column: 1 / -1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 100px 20px;
    text-align: center;
}
.empty-art {
    width: 80px; height: 80px;
    border-radius: 24px;
    background: linear-gradient(135deg, var(--bg-muted), #e2e8f8);
    border: 1px solid var(--border-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.2rem;
    margin-bottom: 20px;
    box-shadow: var(--sh-md);
    position: relative;
}
.empty-art::before {
    content: '';
    position: absolute; inset: -1px;
    border-radius: 25px;
    background: linear-gradient(135deg, rgba(37,99,235,0.15), rgba(6,182,212,0.1));
    z-index: -1;
}
.empty-h {
    font-size: 1.25rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--ink);
    margin-bottom: 10px;
}
.empty-p {
    font-size: 14px;
    color: var(--muted);
    max-width: 320px;
    line-height: 1.7;
    margin-bottom: 28px;
}
/* ══════════════════════════════════════════════════════
   PAGINATION — Linear-style
══════════════════════════════════════════════════════ */
.pagi-outer {
    margin-top: 48px;
    display: flex;
    justify-content: center;
}
.pagi-outer nav {
    display: flex;
    align-items: center;
    gap: 4px;
}
.pagi-outer nav a,
.pagi-outer nav span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    border-radius: var(--r-sm);
    font-size: 13px;
    font-weight: 600;
    border: 1.5px solid var(--border-md);
    text-decoration: none;
    transition: all var(--t) var(--ease);
    color: var(--muted);
    background: var(--surface);
    letter-spacing: -0.01em;
}
.pagi-outer nav a:hover {
    border-color: rgba(37,99,235,0.22);
    color: var(--blue);
    background: rgba(37,99,235,0.04);
    transform: translateY(-1px);
}
.pagi-outer [aria-current="page"] > span {
    background: linear-gradient(135deg, var(--blue-dark), var(--blue-light)) !important;
    color: #fff !important;
    border-color: transparent !important;
    box-shadow: var(--sh-blue) !important;
}
/* ══════════════════════════════════════════════════════
   DIVIDER / separator
══════════════════════════════════════════════════════ */
.divider {
    height: 1px;
    background: linear-gradient(90deg,
        transparent, var(--border-lg) 30%,
        var(--border-lg) 70%, transparent);
    border: none;
    margin: 0;
}
/* ══════════════════════════════════════════════════════
   STATIC QUALITY CONTENT — "Why read?" strip
══════════════════════════════════════════════════════ */
.quality-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1px;
    background: var(--border);
    border: 1px solid var(--border-md);
    border-radius: var(--r-xl);
    overflow: hidden;
    margin-bottom: 36px;
    box-shadow: var(--sh-sm);
}
@media (max-width: 768px) { .quality-strip { grid-template-columns: 1fr; } }
.qs-item {
    background: var(--surface);
    padding: 22px 24px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transition: background var(--t);
}
.qs-item:hover { background: var(--surface-2); }
.qs-icon {
    width: 38px; height: 38px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.qs-icon.blue { background: rgba(37,99,235,0.08); border: 1px solid rgba(37,99,235,0.13); }
.qs-icon.emerald { background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.13); }
.qs-icon.violet { background: rgba(124,58,237,0.08); border: 1px solid rgba(124,58,237,0.13); }
.qs-text {}
.qs-title {
    font-size: 13px; font-weight: 700;
    color: var(--ink); margin-bottom: 3px;
    letter-spacing: -0.01em;
}
.qs-desc {
    font-size: 12px; color: var(--muted);
    line-height: 1.6; font-weight: 400;
}
/* ══════════════════════════════════════════════════════
   STAGGER ANIMATION DELAYS
══════════════════════════════════════════════════════ */
.au-1 { animation: fade-up 0.75s var(--ease) 0.05s both; }
.au-2 { animation: fade-up 0.75s var(--ease) 0.15s both; }
.au-3 { animation: fade-up 0.75s var(--ease) 0.25s both; }
.au-4 { animation: fade-up 0.75s var(--ease) 0.35s both; }
</style>
{{-- ══════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════ --}}
<section class="hero" aria-label="Page header">
    <div class="hero-grid" aria-hidden="true"></div>
    <div class="hero-dots" aria-hidden="true"></div>
    <div class="hero-scan" aria-hidden="true"></div>
    <div class="orb orb-1" aria-hidden="true"></div>
    <div class="orb orb-2" aria-hidden="true"></div>
    <div class="orb orb-3" aria-hidden="true"></div>
    <div class="hero-fade" aria-hidden="true"></div>
    <div class="hero-inner">
        {{-- Back link --}}
        @isset($filterKategori)
        <a href="/artikel" class="back-link au-1" aria-label="Kembali ke semua artikel">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
            Semua Artikel
        </a>
        @endisset
        @isset($filterTag)
        <a href="/artikel" class="back-link au-1" aria-label="Kembali ke semua artikel">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
            Semua Artikel
        </a>
        @endisset
        {{-- Status badge --}}
        <div class="h-status au-1" role="status" aria-label="Platform aktif">
            <span class="h-status-beacon" aria-hidden="true"></span>
            Platform Konten Mahasiswa
        </div>
        {{-- Headline --}}
        <h1 class="h-headline au-2">
            @isset($filterKategori)
                <span class="h-headline-serif">{{ $filterKategori->name }}</span>
            @elseif(isset($filterTag))
                #<span class="h-headline-serif">{{ $filterTag->name }}</span>
            @else
                Temukan <span class="h-headline-serif">Inspirasi</span><br>dari Sesama
            @endisset
        </h1>
        <p class="h-desc au-3">
            @isset($filterKategori)
                Artikel pilihan dalam kategori <strong style="color:rgba(255,255,255,0.6);">{{ $filterKategori->name }}</strong> — ditulis oleh mahasiswa, untuk mahasiswa.
            @elseif(isset($filterTag))
                Semua artikel bertag <strong style="color:rgba(255,255,255,0.6)">#{{ $filterTag->name }}</strong> — perspektif segar dari mahasiswa.
            @else
                Cerita, pengalaman, dan wawasan dari komunitas mahasiswa. Konten otentik yang relevan dengan perjalanan akademikmu.
            @endisset
        </p>
        {{-- Stats strip --}}
        <div class="hero-stats au-4" aria-label="Statistik platform">
            <div class="h-stat">
                <div class="h-stat-val">{{ number_format($posts->total() ?? 0) }}</div>
                <div class="h-stat-lbl">Artikel</div>
            </div>
            <div class="h-stat">
                <div class="h-stat-val">{{ isset($kategoris) ? $kategoris->count() : '—' }}</div>
                <div class="h-stat-lbl">Topik</div>
            </div>
            <div class="h-stat">
                <div class="h-stat-val">∞</div>
                <div class="h-stat-lbl">Inspirasi</div>
            </div>
        </div>
    </div>
</section>
{{-- ══════════════════════════════════════════════════════
     PAGE BODY
══════════════════════════════════════════════════════ --}}
<div class="page-body" style="background:#f8f9fc;">
    {{-- ── FILTER COMMAND BAR ── --}}
    @if(!isset($filterKategori) && !isset($filterTag))
    <div class="command-bar sr" id="filter-panel" role="search" aria-label="Filter artikel">
        <div class="command-bar-inner">
            <div class="cb-header">
                <span class="cb-title">Filter & Pencarian</span>
                @auth
                <a href="/dashboard/create" class="btn-dark" id="write-article-btn">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Tulis Artikel
                </a>
                @endauth
            </div>
            <form method="GET" id="filter-form">
                <div class="cb-grid">
                    {{-- Search --}}
                    <div class="cb-field">
                        <label class="cb-label" for="search-input">Cari artikel</label>
                        <div class="cb-search-wrap">
                            <svg class="cb-search-icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                            </svg>
                            <input
                                type="search"
                                id="search-input"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Ketik judul, topik, atau kata kunci…"
                                class="cb-input"
                                autocomplete="off"
                            >
                        </div>
                    </div>
                    {{-- Kategori --}}
                    <div class="cb-field">
                        <label class="cb-label" for="categori-select">Topik</label>
                        <div class="cb-select-wrap">
                            <select id="categori-select" name="categori" class="cb-input" style="padding-right:36px;">
                                <option value="">Semua Topik</option>
                                @foreach($kategoris as $k)
                                <option value="{{ $k->slug }}" @selected(request('categori') === $k->slug)>
                                    {{ $k->name }}
                                </option>
                                @endforeach
                            </select>
                            <svg class="cb-select-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                    {{-- Sort --}}
                    <div class="cb-field">
                        <label class="cb-label" for="sort-select">Urutkan</label>
                        <div class="cb-select-wrap">
                            <select id="sort-select" name="sort" class="cb-input" style="padding-right:36px;">
                                <option value="latest"  @selected(($sort ?? 'latest') === 'latest')>Terbaru</option>
                                <option value="popular" @selected(($sort ?? 'latest') === 'popular')>Terpopuler</option>
                            </select>
                            <svg class="cb-select-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                    {{-- Actions --}}
                    <div class="cb-field">
                        <label class="cb-label" aria-hidden="true" style="opacity:0;">Aksi</label>
                        <div class="cb-actions">
                            <button type="submit" class="btn-primary" id="search-btn" aria-label="Terapkan filter">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                                </svg>
                                Cari
                            </button>
                            @if(request()->hasAny(['search','categori','sort']))
                            <a href="/artikel" class="btn-ghost" id="reset-filter-btn" aria-label="Reset semua filter">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M18 6 6 18M6 6l12 12"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                {{-- Active filter chips --}}
                @if(request()->hasAny(['search','categori','sort']) && (request('search') || request('categori') || request('sort') === 'popular'))
                <div class="cb-bottom">
                    <div class="chip-group">
                        <span class="chip-label">Aktif:</span>
                        @if(request('search'))
                        <span class="filter-chip">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            "{{ request('search') }}"
                        </span>
                        @endif
                        @if(request('categori'))
                        <span class="filter-chip">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/></svg>
                            {{ request('categori') }}
                        </span>
                        @endif
                        @if(request('sort') === 'popular')
                        <span class="filter-chip" style="background:rgba(245,158,11,0.07);border-color:rgba(245,158,11,0.18);color:#b45309;">
                            🔥 Terpopuler
                        </span>
                        @endif
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>
    @else
    <div style="height: 36px;"></div>
    @endif
    {{-- ── Quality strip — static content ── --}}
    @if(!isset($filterKategori) && !isset($filterTag))
    <div class="quality-strip sr sr-delay-1" aria-label="Keunggulan konten" style="margin-top: 24px;">
        <div class="qs-item">
            <div class="qs-icon blue" aria-hidden="true">✍️</div>
            <div class="qs-text">
                <div class="qs-title">Ditulis Mahasiswa</div>
                <div class="qs-desc">Konten autentik dari pengalaman nyata kehidupan kampus</div>
            </div>
        </div>
        <div class="qs-item">
            <div class="qs-icon emerald" aria-hidden="true">🎯</div>
            <div class="qs-text">
                <div class="qs-title">Relevan & Terkini</div>
                <div class="qs-desc">Topik yang sesuai dengan tantangan mahasiswa masa kini</div>
            </div>
        </div>
        <div class="qs-item">
            <div class="qs-icon violet" aria-hidden="true">💡</div>
            <div class="qs-text">
                <div class="qs-title">Bebas Berbagi</div>
                <div class="qs-desc">Platform terbuka untuk semua mahasiswa berbagi ide dan cerita</div>
            </div>
        </div>
    </div>
    @endif
    {{-- ── Results bar ── --}}
    <div class="results-bar sr sr-delay-2" role="status" aria-live="polite">
        <p class="results-count">
            @if($posts->total() > 0)
                Menampilkan <strong>{{ $posts->count() }}</strong>
                @if($posts->total() > $posts->count())
                dari <strong>{{ number_format($posts->total()) }}</strong>
                @endif
                artikel
            @else
                Tidak ada artikel ditemukan
            @endif
        </p>
        <div style="display:flex;gap:8px;align-items:center;">
            @if(($sort ?? '') === 'popular')
            <span class="results-sort-pill" aria-label="Diurutkan berdasarkan popularitas">
                🔥 Terpopuler
            </span>
            @endif
        </div>
    </div>
    {{-- ══ ARTICLE GRID ══ --}}
    <div class="articles-grid" id="articles-grid" aria-label="Daftar artikel">
        @forelse($posts as $i => $p)
        <article class="a-card @if($i === 0 && !isset($filterKategori) && !isset($filterTag)) featured @endif"
                 data-idx="{{ $i }}"
                 aria-labelledby="title-{{ $p->id }}">
            {{-- Image --}}
            <a href="/artikel/{{ $p->slug }}"
               class="a-img-shell"
               aria-label="Buka artikel: {{ $p->title }}"
               tabindex="-1">
                @if($p->cover_image)
                    <img
                        src="{{ asset($p->cover_image) }}"
                        class="a-img"
                        alt="Cover artikel: {{ $p->title }}"
                        loading="{{ $i < 3 ? 'eager' : 'lazy' }}"
                        decoding="async"
                    >
                @else
                    <div class="a-placeholder">
                        <div class="a-placeholder-bg"></div>
                        <div class="a-placeholder-pattern"></div>
                        <span class="a-placeholder-icon" aria-hidden="true">📝</span>
                    </div>
                @endif
                {{-- Category badge --}}
                <span class="a-cat {{ $p->categori->color ?? '' }}" aria-label="Kategori: {{ $p->categori->name }}">
                    {{ $p->categori->name }}
                </span>
                {{-- Photo count --}}
                @if($p->images->count() > 0)
                <div class="a-photo-count" aria-label="{{ $p->images->count() }} foto">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                    {{ $p->images->count() }}
                </div>
                @endif
            </a>
            {{-- Body --}}
            <div class="a-body">
                {{-- Featured label --}}
                @if($i === 0 && !isset($filterKategori) && !isset($filterTag))
                <div class="featured-badge" aria-label="Artikel pilihan">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    Artikel Pilihan
                </div>
                @endif
                {{-- Meta row --}}
                <div class="a-meta">
                    <time class="a-time" datetime="{{ $p->created_at->toIso8601String() }}">
                        {{ $p->created_at->diffForHumans() }}
                    </time>
                    <div class="a-metrics">
                        <span class="a-metric" aria-label="{{ number_format($p->views) }} penayangan">
                            <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            {{ number_format($p->views) }}
                        </span>
                        <span class="a-metric hearts" aria-label="{{ $p->likes()->count() }} suka">
                            <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                            </svg>
                            {{ $p->likes()->count() }}
                        </span>
                    </div>
                </div>
                {{-- Title --}}
                <a href="/artikel/{{ $p->slug }}" class="a-title" id="title-{{ $p->id }}">
                    {{ $p->title }}
                </a>
                {{-- Excerpt --}}
                <p class="a-excerpt">{!! strip_tags(Str::limit($p->body, 110)) !!}</p>
                {{-- Footer --}}
                <div class="a-footer">
                    <a href="/mahasiswa/{{ $p->author->username }}" class="a-author" aria-label="Profil {{ $p->author->name }}">
                        <img
                            src="{{ $p->author->avatar ? asset($p->author->avatar) : asset('img/avatar_default.png') }}"
                            class="a-avatar"
                            alt="Avatar {{ $p->author->name }}"
                            loading="lazy"
                        >
                        <span class="a-author-name">{{ $p->author->name }}</span>
                    </a>
                    <a href="/artikel/{{ $p->slug }}" class="a-read-btn" aria-label="Baca artikel {{ $p->title }}">
                        Baca
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="empty-shell" role="status">
            <div class="empty-art" aria-hidden="true">📭</div>
            <h2 class="empty-h">Tidak ada artikel</h2>
            <p class="empty-p">Coba ubah kata kunci pencarian atau reset filter untuk melihat semua konten.</p>
            <a href="/artikel" class="btn-primary" id="reset-empty-btn">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-9 9"/>
                    <path d="M3 3v4h4"/>
                </svg>
                Reset Filter
            </a>
        </div>
        @endforelse
    </div>
    {{-- Pagination --}}
    @if($posts->hasPages())
    <div class="pagi-outer" role="navigation" aria-label="Navigasi halaman">
        {{ $posts->links() }}
    </div>
    @endif
</div>
<script>
(function () {
    'use strict';
    /* ── Scroll reveal ─────────────────────────────────── */
    const srEls = document.querySelectorAll('.sr');
    if ('IntersectionObserver' in window) {
        const srObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    srObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });
        srEls.forEach(el => srObserver.observe(el));
    } else {
        srEls.forEach(el => el.classList.add('visible'));
    }
    /* ── Staggered card reveal ─────────────────────────── */
    const cards = document.querySelectorAll('.a-card');
    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const idx  = parseInt(entry.target.dataset.idx || '0', 10);
                const col  = idx % 3;
                const row  = Math.floor(idx / 3);
                const delay = Math.min(row * 55 + col * 45, 400);
                setTimeout(() => {
                    entry.target.style.animation = `card-reveal 0.55s cubic-bezier(0.16,1,0.3,1) ${delay}ms both`;
                    entry.target.classList.add('revealed');
                }, delay);
                cardObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -25px 0px' });
    cards.forEach(c => cardObserver.observe(c));
    /* ── Hero floating particles ───────────────────────── */
    const hero = document.querySelector('.hero');
    if (hero) {
        const frag = document.createDocumentFragment();
        const wrap = document.createElement('div');
        wrap.setAttribute('aria-hidden', 'true');
        wrap.style.cssText =
            'position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:3;';
        const palettes = [
            'rgba(37,99,235,0.5)',
            'rgba(6,182,212,0.4)',
            'rgba(255,255,255,0.25)',
            'rgba(124,58,237,0.3)',
            'rgba(34,211,238,0.35)',
        ];
        for (let i = 0; i < 20; i++) {
            const dot = document.createElement('div');
            const sz  = Math.random() * 2.8 + 0.8;
            const dur = (Math.random() * 12 + 9).toFixed(1);
            const del = (Math.random() * 16).toFixed(1);
            const col = palettes[Math.floor(Math.random() * palettes.length)];
            dot.style.cssText = `
                position:absolute;
                width:${sz}px;height:${sz}px;border-radius:50%;
                left:${(Math.random() * 100).toFixed(1)}%;
                top:${(Math.random() * 100).toFixed(1)}%;
                background:${col};
                animation:float-up ${dur}s ${del}s ease-in-out infinite;
            `;
            wrap.appendChild(dot);
        }
        frag.appendChild(wrap);
        hero.insertBefore(frag, hero.firstChild);
    }
    /* ── Card hover micro-glow ─────────────────────────── */
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width  * 100).toFixed(1);
            const y = ((e.clientY - rect.top)  / rect.height * 100).toFixed(1);
            card.style.setProperty('--mx', x + '%');
            card.style.setProperty('--my', y + '%');
        });
        card.addEventListener('mouseleave', () => {
            card.style.removeProperty('--mx');
            card.style.removeProperty('--my');
        });
    });
    /* ── Keyboard: submit form on Enter in search ──────── */
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('filter-form')?.submit();
            }
        });
    }
    /* ── Auto-submit on select change ─────────────────── */
    ['categori-select', 'sort-select'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', () => {
                document.getElementById('filter-form')?.submit();
            });
        }
    });
})();
</script>
</x-layouts>
