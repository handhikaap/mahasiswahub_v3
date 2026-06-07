<x-layouts title="Hubungi Kami · MahasiswaHub">
<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap');

.ct-page {
    --bg: #f9f9fb;
    --surface: #ffffff;
    --hero-bg: #07070a;
    --blue: #2563eb;
    --cyan: #06b6d4;
    font-family: 'Inter', sans-serif;
    background: var(--bg);
}

/* Keyframes */
@keyframes ct-orbA { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(40px,-30px) scale(1.07);} }
@keyframes ct-orbB { 0%,100%{transform:translate(0,0);} 50%{transform:translate(-35px,25px);} }
@keyframes ct-fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }

/* Hero */
.ct-hero {
    background: var(--hero-bg);
    position: relative;
    overflow: hidden;
    padding: 80px 0 140px;
}
.ct-hero-grid {
    position: absolute; inset: 0; pointer-events: none;
    background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
    background-size: 52px 52px;
    -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black, transparent);
    mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black, transparent);
}
.ct-orb { position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none; }
.ct-orb-1 { width: 500px; height: 500px; top: -100px; left: -100px; background: radial-gradient(circle, rgba(37,99,235,.2), transparent 65%); animation: ct-orbA 20s infinite; }
.ct-orb-2 { width: 400px; height: 400px; top: -50px; right: -50px; background: radial-gradient(circle, rgba(6,182,212,.15), transparent 65%); animation: ct-orbB 25s infinite; }
.ct-hero-fade { position: absolute; bottom: 0; left: 0; right: 0; height: 120px; background: linear-gradient(to bottom, transparent, var(--bg)); z-index: 5; pointer-events: none; }
.ct-inner { position: relative; z-index: 10; max-width: 1200px; margin: 0 auto; padding: 0 24px; text-align: center; }

.ct-badge {
    display: inline-flex; align-items: center; gap: 9px;
    padding: 7px 16px; border-radius: 99px;
    background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1);
    font-size: 11px; font-weight: 600; letter-spacing: .05em;
    color: rgba(255,255,255,.6); margin-bottom: 24px;
    animation: ct-fadeUp .7s both;
}
.ct-h1 {
    font-size: clamp(2.4rem, 5vw, 4rem); font-weight: 800; color: #fff;
    line-height: 1.1; margin-bottom: 18px; letter-spacing: -0.03em;
    animation: ct-fadeUp .7s .1s both;
}
.ct-h1 span {
    font-family: 'Instrument Serif', serif; font-style: italic;
    background: linear-gradient(135deg, #60a5fa, #22d3ee);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}
.ct-lead {
    font-size: clamp(.95rem, 1.2vw, 1.1rem); color: rgba(255,255,255,.5);
    max-width: 500px; margin: 0 auto 40px; line-height: 1.6;
    animation: ct-fadeUp .7s .2s both;
}

/* Content */
.ct-content {
    max-width: 1100px; margin: -80px auto 80px; padding: 0 24px;
    position: relative; z-index: 20;
    display: grid; grid-template-columns: 1fr; gap: 32px;
    animation: ct-fadeUp .8s .3s both;
}
@media(min-width: 992px) {
    .ct-content { grid-template-columns: 1.2fr 1fr; gap: 48px; }
}

.ct-card {
    background: var(--surface); border-radius: 24px;
    padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.05);
}
@media(max-width: 640px) {
    .ct-card { padding: 24px; }
}

.form-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
.form-input { 
    width: 100%; border: 1.5px solid #e2e8f0; border-radius: 12px;
    padding: 12px 16px; font-size: 14px; background: #f8fafc;
    transition: all 0.2s; outline: none; font-family: 'Inter', sans-serif;
}
.form-input:focus { border-color: var(--blue); background: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }

.btn-submit {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px; border-radius: 12px; border: none;
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
    color: #fff; font-weight: 700; font-size: 14.5px;
    cursor: pointer; transition: all 0.3s;
    box-shadow: 0 4px 14px rgba(37,99,235,0.3);
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37,99,235,0.4); }

.info-item { display: flex; gap: 16px; margin-bottom: 24px; }
.info-icon { width: 48px; height: 48px; border-radius: 14px; background: rgba(37,99,235,0.08); color: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.info-title { font-size: 14px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
.info-text { font-size: 13.5px; color: #64748b; line-height: 1.5; }

/* Static Extra Section */
.faq-box { margin-top: 24px; padding-top: 24px; border-top: 1px solid #f1f5f9; }
.faq-q { font-size: 13.5px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
.faq-a { font-size: 13px; color: #64748b; line-height: 1.6; margin-bottom: 16px; }

</style>

<div class="ct-page">
    <section class="ct-hero">
        <div class="ct-hero-grid"></div>
        <div class="ct-orb ct-orb-1"></div>
        <div class="ct-orb ct-orb-2"></div>
        <div class="ct-hero-fade"></div>
        <div class="ct-inner">
            <div class="ct-badge">24/7 SUPPORT · FAST RESPONSE</div>
            <h1 class="ct-h1">Hubungi <span>Kami</span></h1>
            <p class="ct-lead">Ada pertanyaan, masukan, atau ingin berkolaborasi? Jangan ragu untuk menghubungi tim MahasiswaHub. Kami siap membantu Anda.</p>
        </div>
    </section>

    <div class="ct-content">
        <!-- Form Area -->
        <div class="ct-card relative">
            <h2 style="font-size:22px;font-weight:800;color:#0f172a;margin-bottom:8px;">Kirim Pesan</h2>
            <p style="font-size:14px;color:#64748b;margin-bottom:32px;">Pesan Anda akan langsung dikirim ke sistem Admin kami.</p>
            
            @if(session('success'))
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:16px;border-radius:12px;margin-bottom:24px;display:flex;gap:12px;">
                <div style="font-size:20px;">✅</div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:#166534;">Berhasil Terkirim!</div>
                    <div style="font-size:13px;color:#15803d;">{{ session('success') }}</div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" style="display:flex;flex-direction:column;gap:20px;">
                @csrf

                
                <div style="display:flex;flex-wrap:wrap;gap:20px;">
                    <div style="flex:1;min-width:200px;">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" class="form-input @error('name') !border-red-400 !bg-red-50 @enderror">
                        @error('name')<p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>@enderror
                    </div>
                    <div style="flex:1;min-width:200px;">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="budi@example.com" class="form-input @error('email') !border-red-400 !bg-red-50 @enderror">
                        @error('email')<p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label">Subjek Pesan</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Penawaran Kerja Sama Media Partner" class="form-input @error('subject') !border-red-400 !bg-red-50 @enderror">
                    @error('subject')<p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Detail Pesan</label>
                    <textarea name="message" rows="5" placeholder="Tuliskan pesan, pertanyaan, atau penawaran Anda secara detail..." class="form-input @error('message') !border-red-400 !bg-red-50 @enderror" style="resize:none;">{{ old('message') }}</textarea>
                    @error('message')<p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-submit mt-2">
                    Kirim Pesan Sekarang
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </button>
            </form>
        </div>

        <!-- Info Area -->
        <div>
            <div class="ct-card" style="margin-bottom: 24px;">
                <h3 style="font-size:18px;font-weight:800;color:#0f172a;margin-bottom:24px;">Informasi Kontak</h3>
                
                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div>
                        <div class="info-title">Email Resmi</div>
                        <div class="info-text">hello@mahasiswahub.id<br>support@mahasiswahub.id</div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📱</div>
                    <div>
                        <div class="info-title">WhatsApp Admin</div>
                        <div class="info-text">+62 812 3456 7890<br>(Hanya Chat, Jam Kerja 09.00 - 17.00)</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">🏢</div>
                    <div>
                        <div class="info-title">Kantor Operasional</div>
                        <div class="info-text">Jl. Telekomunikasi No. 1, Bojongsoang<br>Bandung, Jawa Barat, 40257</div>
                    </div>
                </div>
            </div>

            <!-- FAQ Static Area -->
            <div class="ct-card" style="background: linear-gradient(135deg, #eff6ff, #ffffff); border-color: #dbeafe;">
                <h3 style="font-size:16px;font-weight:800;color:#1e40af;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                    <span>🤝</span> Kolaborasi & Kerja Sama
                </h3>
                <p style="font-size:13.5px;color:#334155;line-height:1.6;margin-bottom:16px;">
                    Kami terbuka untuk segala bentuk kolaborasi dengan kampus, organisasi mahasiswa (BEM/HIMA), atau perusahaan.
                </p>
                
                <div class="faq-box">
                    <div class="faq-q">Apakah menerima Media Partner?</div>
                    <div class="faq-a">Ya! Kami sering mendukung event-event kemahasiswaan nasional. Pilih subjek "Kerja Sama Media Partner" saat mengirim pesan.</div>
                    
                    <div class="faq-q">Bagaimana perusahaan memposting lowongan?</div>
                    <div class="faq-a">Perusahaan dapat langsung mendaftar sebagai User dan menghubungi kami untuk verifikasi status akun rekruter.</div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layouts>
