<x-guest-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');
/* ── Force body dark, nuke guest-layout card ── */
html,body{margin:0;padding:0;background:#07070a!important;overflow:hidden!important;font-family:'Inter',-apple-system,sans-serif!important;}
body>div{all:unset!important;display:block!important;}
body>div>*{all:unset!important;display:block!important;}
/* ════════════════════════════════════════════
   LOGIN SHELL — Full viewport takeover
════════════════════════════════════════════ */
.lsh{
    position:fixed;inset:0;z-index:9999;
    display:grid;grid-template-columns:1fr;
    font-family:'Inter',-apple-system,sans-serif;
    -webkit-font-smoothing:antialiased;
    overflow:hidden;
}
@media(min-width:1024px){.lsh{grid-template-columns:1.1fr .9fr;}}
/* ── Keyframes ── */
@keyframes lsh-in    {from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
@keyframes lsh-scan  {0%{top:-2%}100%{top:103%}}
@keyframes lsh-orbA  {0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(36px,-30px) scale(1.07)}}
@keyframes lsh-orbB  {0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,24px)}}
@keyframes lsh-pulse {0%,100%{transform:scale(1);opacity:.6}50%{transform:scale(1.7);opacity:0}}
@keyframes lsh-blink {0%,100%{opacity:1}50%{opacity:.18}}
@keyframes lsh-grad  {0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
@keyframes lsh-spin  {to{transform:rotate(360deg)}}
@keyframes lsh-float {0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
/* ════ LEFT PANEL ════ */
.lsh-left{
    display:none;flex-direction:column;justify-content:space-between;
    background:#07070a;padding:44px 48px;
    position:relative;overflow:hidden;
}
@media(min-width:1024px){.lsh-left{display:flex;}}
/* Dot grid */
.lsh-grid{
    position:absolute;inset:0;pointer-events:none;
    background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);
    background-size:56px 56px;
    -webkit-mask-image:radial-gradient(ellipse 90% 85% at 50% 35%,black,transparent);
    mask-image:radial-gradient(ellipse 90% 85% at 50% 35%,black,transparent);
}
/* Orbs */
.lsh-orb{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;}
.lsh-orb1{width:600px;height:600px;top:-200px;left:-130px;background:radial-gradient(circle,rgba(37,99,235,.24),transparent 65%);animation:lsh-orbA 26s ease-in-out infinite;}
.lsh-orb2{width:440px;height:440px;bottom:-90px;right:-90px;background:radial-gradient(circle,rgba(6,182,212,.16),transparent 65%);animation:lsh-orbB 32s ease-in-out infinite;}
.lsh-orb3{width:280px;height:280px;top:42%;left:48%;background:radial-gradient(circle,rgba(124,58,237,.1),transparent 65%);animation:lsh-orbA 20s ease-in-out 6s infinite;}
/* Scan line */
.lsh-scan{position:absolute;left:0;right:0;height:1px;pointer-events:none;z-index:1;background:linear-gradient(90deg,transparent,rgba(96,165,250,.5) 20%,rgba(34,211,238,.8) 50%,rgba(96,165,250,.5) 80%,transparent);animation:lsh-scan 9s linear infinite;}
/* Noise */
.lsh-noise{position:absolute;inset:0;opacity:.015;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:160px;}
/* Content */
.lsh-top,.lsh-bot{position:relative;z-index:2;}
/* Logo */
.lsh-logo{display:inline-flex;align-items:center;gap:11px;text-decoration:none;margin-bottom:60px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) both;}
.lsh-logo-mark{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:900;color:#fff;letter-spacing:-.03em;box-shadow:0 4px 20px rgba(37,99,235,.5),inset 0 1px 0 rgba(255,255,255,.2);}
.lsh-logo-text{font-size:15.5px;font-weight:800;color:#fff;letter-spacing:-.025em;}
/* Live badge */
.lsh-badge{display:inline-flex;align-items:center;gap:9px;font-size:11px;font-weight:700;letter-spacing:.06em;color:rgba(255,255,255,.4);padding:6px 14px;border-radius:99px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.09);margin-bottom:20px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .08s both;}
.lsh-dot{width:7px;height:7px;border-radius:50%;background:#22d3ee;box-shadow:0 0 10px rgba(34,211,238,.95);animation:lsh-blink 2.2s ease-in-out infinite;position:relative;flex-shrink:0;}
.lsh-dot::before{content:'';position:absolute;inset:-5px;border-radius:50%;border:1px solid rgba(34,211,238,.3);animation:lsh-pulse 2.2s ease-out infinite;}
/* Headline */
.lsh-h2{font-size:clamp(2.1rem,3vw,3rem);font-weight:800;letter-spacing:-.05em;line-height:1.06;color:#fff;margin-bottom:16px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .12s both;}
.lsh-h2 .serif{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;background:linear-gradient(135deg,#60a5fa,#22d3ee,#a78bfa);background-size:200%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:lsh-grad 5s ease infinite;}
.lsh-sub{font-size:14.5px;color:rgba(255,255,255,.35);line-height:1.75;max-width:340px;margin-bottom:40px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .16s both;}
/* Feature list */
.lsh-feats{display:flex;flex-direction:column;gap:13px;margin-bottom:48px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .2s both;}
.lsh-feat{display:flex;align-items:center;gap:12px;}
.lsh-feat-icon{width:34px;height:34px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:15px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);}
.lsh-feat-text{font-size:13.5px;color:rgba(255,255,255,.45);font-weight:500;}
.lsh-feat-text b{color:rgba(255,255,255,.78);font-weight:700;}
/* Stats */
.lsh-stats{display:flex;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:16px;overflow:hidden;width:fit-content;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .26s both;}
.lsh-stat{padding:16px 22px;position:relative;}
.lsh-stat::after{content:'';position:absolute;top:18%;bottom:18%;right:0;width:1px;background:rgba(255,255,255,.07);}
.lsh-stat:last-child::after{display:none;}
.lsh-stat-n{font-size:1.35rem;font-weight:900;color:#fff;letter-spacing:-.04em;line-height:1;}
.lsh-stat-l{font-size:10px;color:rgba(255,255,255,.26);font-weight:700;letter-spacing:.05em;text-transform:uppercase;margin-top:4px;}
/* Testimonial */
.lsh-testi{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:18px 20px;margin-top:18px;animation:lsh-in .7s cubic-bezier(0.16,1,.3,1) .3s both;}
.lsh-testi-q{font-size:13px;color:rgba(255,255,255,.5);line-height:1.72;font-style:italic;margin-bottom:12px;}
.lsh-testi-a{display:flex;align-items:center;gap:9px;}
.lsh-testi-av{width:28px;height:28px;border-radius:9px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:900;color:#fff;}
.lsh-testi-name{font-size:12px;font-weight:700;color:rgba(255,255,255,.45);}
.lsh-testi-role{font-size:10.5px;color:rgba(255,255,255,.22);margin-top:1px;}
/* ════ RIGHT PANEL ════ */
.lsh-right{
    background:#fff;
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    overflow-y:auto;padding:36px 24px;
    position:relative;
}
@media(min-width:640px){.lsh-right{padding:52px 44px;}}
@media(min-width:1024px){.lsh-right{padding:56px 68px;border-left:1.5px solid rgba(0,0,0,.06);}}
/* Bottom gradient strip */
.lsh-strip{position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#2563eb,#06b6d4,#7c3aed);background-size:200%;animation:lsh-grad 4s ease infinite;}
.lsh-form-wrap{width:100%;max-width:396px;position:relative;z-index:1;}
/* Mobile logo */
.lsh-mlogo{display:flex;align-items:center;gap:9px;margin-bottom:32px;}
@media(min-width:1024px){.lsh-mlogo{display:none;}}
.lsh-mmark{width:32px;height:32px;border-radius:9px;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:900;color:#fff;box-shadow:0 4px 14px rgba(37,99,235,.35);}
.lsh-mname{font-size:15px;font-weight:800;color:#09090b;letter-spacing:-.025em;}
/* Form heading */
.lsh-eyebrow{font-size:10.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#a1a1aa;margin-bottom:10px;}
.lsh-title{font-size:1.85rem;font-weight:800;letter-spacing:-.045em;color:#09090b;line-height:1.08;margin-bottom:9px;}
.lsh-sub{font-size:13.5px;color:#71717a;line-height:1.65;margin-bottom:30px;}
/* Status */
.lsh-status{background:#f0fdf4;border:1.5px solid #bbf7d0;color:#15803d;border-radius:10px;padding:11px 14px;font-size:13px;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:7px;}
/* Field group */
.lsh-grp{margin-bottom:16px;}
.lsh-lbl{display:block;font-size:13px;font-weight:700;color:#18181b;letter-spacing:-.01em;margin-bottom:7px;}
.lsh-lrow{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px;}
.lsh-forgot{font-size:12px;font-weight:700;color:#2563eb;text-decoration:none;transition:color .15s;}
.lsh-forgot:hover{color:#1d4ed8;}
/* Input */
.lsh-iwrap{position:relative;}
.lsh-iico{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#c4c4c4;pointer-events:none;}
.lsh-inp{
    width:100%;background:#f5f5f7;border:1.5px solid rgba(0,0,0,.08);
    border-radius:12px;padding:12px 14px 12px 40px;font-size:14px;
    color:#09090b;font-family:'Inter',inherit;outline:none;
    transition:border-color .2s,background .2s,box-shadow .2s;
    -webkit-appearance:none;appearance:none;box-sizing:border-box;
}
.lsh-inp:focus{border-color:#2563eb;background:#fff;box-shadow:0 0 0 3.5px rgba(37,99,235,.1);}
.lsh-inp::placeholder{color:#c0c0c6;}
.lsh-inp.err{border-color:#ef4444;background:#fff5f5;}
.lsh-inp.err:focus{box-shadow:0 0 0 3.5px rgba(239,68,68,.09);}
.lsh-err{font-size:12px;color:#ef4444;font-weight:600;margin-top:5px;display:flex;align-items:center;gap:4px;}
/* Eye */
.lsh-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#c4c4c4;display:flex;align-items:center;padding:4px;transition:color .15s;}
.lsh-eye:hover{color:#71717a;}
/* Remember */
.lsh-rem{display:flex;align-items:center;gap:9px;cursor:pointer;margin-bottom:24px;}
.lsh-chk{accent-color:#2563eb;width:16px;height:16px;cursor:pointer;border-radius:5px;flex-shrink:0;}
.lsh-rem-lbl{font-size:13px;color:#71717a;font-weight:500;}
/* Submit button */
.lsh-btn{
    width:100%;padding:13px 20px;border-radius:12px;border:none;
    font-size:14.5px;font-weight:800;letter-spacing:-.015em;
    font-family:'Inter',inherit;cursor:pointer;color:#fff;
    background:linear-gradient(135deg,#1a3fcb,#2563eb,#3b82f6);
    background-size:200% auto;
    box-shadow:0 1px 3px rgba(37,99,235,.18),0 5px 20px rgba(37,99,235,.28),inset 0 1px 0 rgba(255,255,255,.18);
    transition:all .35s cubic-bezier(0.16,1,.3,1);
    display:flex;align-items:center;justify-content:center;gap:9px;
    margin-bottom:22px;animation:lsh-grad 5s ease infinite;
    position:relative;overflow:hidden;
}
.lsh-btn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.12),transparent);opacity:0;transition:opacity .2s;}
.lsh-btn:hover{transform:translateY(-2px);box-shadow:0 2px 8px rgba(37,99,235,.25),0 10px 28px rgba(37,99,235,.38);}
.lsh-btn:hover::before{opacity:1;}
.lsh-btn:active{transform:translateY(0);}
/* Divider */
.lsh-div{display:flex;align-items:center;gap:12px;margin-bottom:16px;}
.lsh-div::before,.lsh-div::after{content:'';flex:1;height:1px;background:rgba(0,0,0,.07);}
.lsh-div-t{font-size:11px;color:#c4c4c4;font-weight:700;white-space:nowrap;letter-spacing:.04em;}
/* Register */
.lsh-reg{text-align:center;font-size:13.5px;color:#71717a;}
.lsh-reg a{color:#2563eb;font-weight:800;text-decoration:none;transition:color .15s;}
.lsh-reg a:hover{color:#1d4ed8;text-decoration:underline;text-underline-offset:3px;}
/* Trust */
.lsh-trust{display:flex;align-items:center;justify-content:center;gap:18px;flex-wrap:wrap;margin-top:24px;padding-top:20px;border-top:1px solid rgba(0,0,0,.06);}
.lsh-trust-i{display:flex;align-items:center;gap:5px;font-size:11px;color:#c4c4c4;font-weight:600;}
/* Back link */
.lsh-back{display:block;text-align:center;margin-top:20px;font-size:12.5px;color:#a1a1aa;text-decoration:none;transition:color .15s;}
.lsh-back:hover{color:#71717a;}
</style>
<div class="lsh">
    {{-- ════ LEFT PANEL — Branding ════ --}}
    <div class="lsh-left">
        <div class="lsh-grid"></div>
        <div class="lsh-orb lsh-orb1"></div>
        <div class="lsh-orb lsh-orb2"></div>
        <div class="lsh-orb lsh-orb3"></div>
        <div class="lsh-scan"></div>
        <div class="lsh-noise"></div>
        {{-- Top --}}
        <div class="lsh-top">
            <a href="/" class="lsh-logo">
                <div class="lsh-logo-mark">M</div>
                <span class="lsh-logo-text">MahasiswaHub</span>
            </a>
            <div class="lsh-badge">
                <div class="lsh-dot"></div>
                Platform Komunitas Mahasiswa Indonesia
            </div>
            <h2 class="lsh-h2">
                Satu platform<br>
                untuk semua<br>
                <span class="serif">mahasiswa</span>.
            </h2>
            <p class="lsh-sub">Temukan teman, berbagi ilmu, cari lowongan, dan bangun portofolio bersama ribuan mahasiswa aktif dari seluruh Indonesia.</p>
            <div class="lsh-feats">
                <div class="lsh-feat"><div class="lsh-feat-icon">📝</div><span class="lsh-feat-text">Tulis & baca <b>artikel</b> dari sesama mahasiswa</span></div>
                <div class="lsh-feat"><div class="lsh-feat-icon">💼</div><span class="lsh-feat-text">Temukan <b>lowongan magang</b> & kerja terpercaya</span></div>
                <div class="lsh-feat"><div class="lsh-feat-icon">🗂️</div><span class="lsh-feat-text">Bangun <b>portofolio</b> dan tunjukkan karyamu</span></div>
                <div class="lsh-feat"><div class="lsh-feat-icon">🎓</div><span class="lsh-feat-text"><b>Direktori mahasiswa</b> dari seluruh kampus</span></div>
            </div>
        </div>
        {{-- Bottom --}}
        <div class="lsh-bot">
            <div class="lsh-stats">
                <div class="lsh-stat"><div class="lsh-stat-n">10K+</div><div class="lsh-stat-l">Mahasiswa</div></div>
                <div class="lsh-stat"><div class="lsh-stat-n">500+</div><div class="lsh-stat-l">Artikel</div></div>
                <div class="lsh-stat"><div class="lsh-stat-n">200+</div><div class="lsh-stat-l">Lowongan</div></div>
                <div class="lsh-stat"><div class="lsh-stat-n">Free</div><div class="lsh-stat-l">Selamanya</div></div>
            </div>
            <div class="lsh-testi" style="margin-top:18px;">
                <p class="lsh-testi-q">"MahasiswaHub membantu saya menemukan magang impian dan membangun portofolio yang terlihat profesional hanya dalam beberapa minggu."</p>
                <div class="lsh-testi-a">
                    <div class="lsh-testi-av">R</div>
                    <div>
                        <div class="lsh-testi-name">Rifky A.</div>
                        <div class="lsh-testi-role">Mahasiswa TI · Magang di Tokopedia</div>
                    </div>
                </div>
            </div>
            <p style="font-size:11px;color:rgba(255,255,255,.15);font-weight:500;margin-top:14px;">Bergabung gratis. Tidak perlu kartu kredit.</p>
        </div>
    </div>
    {{-- ════ RIGHT PANEL — Form ════ --}}
    <div class="lsh-right">
        <div class="lsh-strip"></div>
        <div class="lsh-form-wrap">
            {{-- Mobile logo --}}
            <div class="lsh-mlogo">
                <div class="lsh-mmark">M</div>
                <span class="lsh-mname">MahasiswaHub</span>
            </div>
            {{-- Heading --}}
            <p class="lsh-eyebrow">Selamat Datang Kembali</p>
            <h1 class="lsh-title">Masuk ke akun<br>kamu 👋</h1>
            <p class="lsh-sub">Masukkan kredensial akunmu untuk melanjutkan.</p>
            {{-- Session status --}}
            @if(session('status'))
            <div class="lsh-status">✅ {{ session('status') }}</div>
            @endif
            <x-auth-session-status class="mb-4" :status="session('status')" />
            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf
                {{-- Email / Username --}}
                <div class="lsh-grp">
                    <label for="user_cred" class="lsh-lbl">Email atau Username</label>
                    <div class="lsh-iwrap">
                        <svg class="lsh-iico" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input id="user_cred" type="text" name="user_cred"
                               value="{{ old('user_cred') }}" required autofocus
                               placeholder="email@contoh.com atau username"
                               class="lsh-inp {{ $errors->has('user_cred') ? 'err' : '' }}">
                    </div>
                    @error('user_cred')
                    <p class="lsh-err">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                {{-- Password --}}
                <div class="lsh-grp">
                    <div class="lsh-lrow">
                        <label for="password" class="lsh-lbl" style="margin-bottom:0;">Password</label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="lsh-forgot">Lupa password?</a>
                        @endif
                    </div>
                    <div class="lsh-iwrap">
                        <svg class="lsh-iico" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <input id="password" type="password" name="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               class="lsh-inp {{ $errors->has('password') ? 'err' : '' }}"
                               style="padding-right:44px;">
                        <button type="button" class="lsh-eye" tabindex="-1"
                                onclick="const i=document.getElementById('password');const s=this.querySelector('.s'),h=this.querySelector('.h');i.type=i.type==='password'?'text':'password';s.style.display=i.type==='password'?'block':'none';h.style.display=i.type==='password'?'none':'block';">
                            <svg class="s" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:block;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="h" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="lsh-err">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                {{-- Remember --}}
                <label class="lsh-rem">
                    <input type="checkbox" name="remember" class="lsh-chk">
                    <span class="lsh-rem-lbl">Ingat saya di perangkat ini</span>
                </label>
                {{-- Submit --}}
                <button type="submit" class="lsh-btn">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    Masuk ke Akun
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
                {{-- Divider + Register --}}
                <div class="lsh-div"><span class="lsh-div-t">BELUM PUNYA AKUN?</span></div>
                <p class="lsh-reg">
                    <a href="{{ route('register') }}">Daftar sekarang, gratis →</a>
                </p>
            </form>
            {{-- Trust --}}
            <div class="lsh-trust">
                <div class="lsh-trust-i">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Aman & terenkripsi
                </div>
                <div class="lsh-trust-i">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    Gratis selamanya
                </div>
                <div class="lsh-trust-i">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                    10.000+ pengguna
                </div>
            </div>
            <a href="/" class="lsh-back">← Kembali ke Beranda</a>
        </div>
    </div>
</div>
</x-guest-layout>