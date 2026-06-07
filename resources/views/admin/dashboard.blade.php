<x-admin-layout>
<x-slot name="header">Dashboard Admin</x-slot>
 
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300;12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap');
 
    .dash-root {
        font-family: 'DM Sans', sans-serif;
        background: #f7f6f3;
        min-height: 100vh;
        padding: 0;
    }
 
    /* ── Ambient background ── */
    .dash-root::before {
        content: '';
        position: fixed;
        inset: 0;
        background:
            radial-gradient(ellipse 70% 50% at 10% 0%, rgba(147,197,253,.18) 0%, transparent 60%),
            radial-gradient(ellipse 50% 40% at 90% 100%, rgba(196,181,253,.14) 0%, transparent 60%),
            radial-gradient(ellipse 40% 30% at 60% 40%, rgba(167,243,208,.10) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
 
    .dash-wrap { position: relative; z-index: 1; }
 
    /* ── Section label ── */
    .section-eyebrow {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 14px;
    }
 
    /* ══════════════════════════════════
       STAT CARDS
    ══════════════════════════════════ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 32px;
    }
    @media(min-width:768px){ .stats-grid { grid-template-columns: repeat(4,1fr); } }
 
    .stat-card {
        position: relative;
        background: #fff;
        border-radius: 20px;
        padding: 22px 20px 18px;
        border: 1px solid rgba(0,0,0,.05);
        box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.04);
        text-decoration: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow: hidden;
        transition: transform .22s cubic-bezier(.34,1.56,.64,1), box-shadow .22s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px) scale(1.012);
        box-shadow: 0 4px 8px rgba(0,0,0,.04), 0 20px 40px rgba(0,0,0,.08);
    }
 
    /* Decorative blob per card */
    .stat-card::after {
        content: '';
        position: absolute;
        width: 80px; height: 80px;
        border-radius: 50%;
        bottom: -24px; right: -20px;
        filter: blur(28px);
        opacity: .25;
        transition: opacity .3s;
    }
    .stat-card:hover::after { opacity: .45; }
 
    .stat-card.c-blue::after   { background: #3b82f6; }
    .stat-card.c-amber::after  { background: #f59e0b; }
    .stat-card.c-green::after  { background: #10b981; }
    .stat-card.c-purple::after { background: #8b5cf6; }
    .stat-card.c-cyan::after   { background: #06b6d4; }
    .stat-card.c-pink::after   { background: #ec4899; }
    .stat-card.c-teal::after   { background: #14b8a6; }
    .stat-card.c-red::after    { background: #ef4444; }
 
    .stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }
 
    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        transition: transform .22s cubic-bezier(.34,1.56,.64,1);
    }
    .stat-card:hover .stat-icon { transform: scale(1.12) rotate(-4deg); }
 
    .stat-icon.c-blue   { background: #eff6ff; }
    .stat-icon.c-amber  { background: #fffbeb; }
    .stat-icon.c-green  { background: #ecfdf5; }
    .stat-icon.c-purple { background: #f5f3ff; }
    .stat-icon.c-cyan   { background: #ecfeff; }
    .stat-icon.c-pink   { background: #fdf2f8; }
    .stat-icon.c-teal   { background: #f0fdfa; }
    .stat-icon.c-red    { background: #fef2f2; }
 
    .stat-arrow {
        width: 26px; height: 26px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        opacity: 0;
        transition: opacity .2s, transform .2s;
        transform: translateX(-4px);
    }
    .stat-card:hover .stat-arrow { opacity: 1; transform: translateX(0); }
    .stat-arrow svg { width: 12px; height: 12px; color: #64748b; }
 
    .stat-value {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 36px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
        letter-spacing: -.02em;
    }
 
    .stat-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-top: 4px;
    }
    .stat-label.c-blue   { color: #3b82f6; }
    .stat-label.c-amber  { color: #d97706; }
    .stat-label.c-green  { color: #059669; }
    .stat-label.c-purple { color: #7c3aed; }
    .stat-label.c-cyan   { color: #0891b2; }
    .stat-label.c-pink   { color: #db2777; }
    .stat-label.c-teal   { color: #0d9488; }
    .stat-label.c-red    { color: #dc2626; }
 
    /* ══════════════════════════════════
       ALERT BANNERS
    ══════════════════════════════════ */
    .alerts-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 32px;
    }
    @media(min-width:768px){ .alerts-grid { grid-template-columns: repeat(2,1fr); } }
 
    .alert-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        border-radius: 18px;
        padding: 16px 20px;
        text-decoration: none;
        border: 1.5px solid;
        transition: transform .2s ease, box-shadow .2s ease;
        position: relative;
        overflow: hidden;
    }
    .alert-banner:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.09); }
    .alert-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 18px 18px 0 0;
    }
 
    .alert-banner.amber {
        background: linear-gradient(135deg, #fffdf5 0%, #fef9ec 100%);
        border-color: #fde68a;
    }
    .alert-banner.amber::before { background: linear-gradient(90deg, #f59e0b, #f97316); }
 
    .alert-banner.blue {
        background: linear-gradient(135deg, #f0f8ff 0%, #eff6ff 100%);
        border-color: #bfdbfe;
    }
    .alert-banner.blue::before { background: linear-gradient(90deg, #3b82f6, #06b6d4); }
 
    .alert-icon-wrap {
        width: 46px; height: 46px;
        background: #fff;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
        flex-shrink: 0;
    }
 
    .alert-title {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
    }
    .alert-banner.amber .alert-title { color: #92400e; }
    .alert-banner.blue .alert-title  { color: #1e3a5f; }
 
    .alert-sub {
        font-size: 12px;
        font-weight: 500;
        margin-top: 2px;
    }
    .alert-banner.amber .alert-sub { color: #b45309; }
    .alert-banner.blue .alert-sub  { color: #2563eb; }
 
    /* ══════════════════════════════════
       BOTTOM 3-COL PANELS
    ══════════════════════════════════ */
    .panels-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    @media(min-width:1024px){ .panels-grid { grid-template-columns: repeat(3,1fr); } }
 
    .panel {
        background: #fff;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,.05);
        box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.04);
        padding: 24px;
        display: flex;
        flex-direction: column;
    }
 
    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }
 
    .panel-title {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
 
    .panel-title-icon {
        width: 32px; height: 32px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px;
    }
 
    .panel-link {
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        padding: 5px 12px;
        border-radius: 8px;
        transition: all .15s;
        letter-spacing: .02em;
    }
 
    /* User panel */
    .panel-link.blue   { color: #3b82f6; background: #eff6ff; }
    .panel-link.blue:hover { background: #dbeafe; color: #1d4ed8; }
    .panel-link.cyan   { color: #0891b2; background: #ecfeff; }
    .panel-link.cyan:hover { background: #cffafe; color: #0e7490; }
    .panel-link.rose   { color: #e11d48; background: #fff1f2; }
    .panel-link.rose:hover { background: #ffe4e6; color: #be123c; }
 
    /* User row */
    .user-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 14px;
        background: transparent;
        text-decoration: none;
        transition: background .15s, transform .15s;
        margin-bottom: 4px;
        border: 1px solid transparent;
    }
    .user-row:hover {
        background: #f8fafc;
        border-color: #e2e8f0;
        transform: translateX(3px);
    }
 
    .user-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        transition: border-color .15s;
    }
    .user-row:hover .user-avatar { border-color: #93c5fd; }
 
    .user-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.2;
        transition: color .15s;
    }
    .user-row:hover .user-name { color: #2563eb; }
 
    .user-sub {
        font-size: 11px;
        font-weight: 400;
        color: #94a3b8;
        margin-top: 1px;
    }
 
    .role-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: .04em;
        flex-shrink: 0;
    }
    .role-badge.admin { background: #fee2e2; color: #dc2626; }
    .role-badge.user  { background: #f1f5f9; color: #64748b; }
 
    /* Post card */
    .post-card {
        padding: 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        margin-bottom: 8px;
        transition: border-color .15s, background .15s;
        cursor: default;
    }
    .post-card:hover { background: #f0f9ff; border-color: #bae6fd; }
    .post-card:last-child { margin-bottom: 0; }
 
    .post-title {
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color .15s;
    }
    .post-card:hover .post-title { color: #0891b2; }
 
    .post-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 10px;
    }
 
    .post-avatar-initial {
        width: 22px; height: 22px;
        border-radius: 50%;
        background: #cffafe;
        color: #0e7490;
        font-size: 10px;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
 
    .post-author { font-size: 11px; font-weight: 500; color: #64748b; }
    .post-dot { color: #cbd5e1; font-size: 14px; line-height: 1; }
    .post-time { font-size: 10.5px; font-weight: 600; color: #94a3b8; }
 
    /* Contact row */
    .kontak-row {
        display: block;
        padding: 13px 14px;
        border-radius: 14px;
        text-decoration: none;
        margin-bottom: 6px;
        border: 1px solid;
        transition: transform .15s, box-shadow .15s;
    }
    .kontak-row:hover { transform: translateX(3px); box-shadow: 0 4px 16px rgba(0,0,0,.06); }
    .kontak-row:last-child { margin-bottom: 0; }
 
    .kontak-row.unread { background: #f0f7ff; border-color: #bfdbfe; }
    .kontak-row.read   { background: #fafafa; border-color: #f1f5f9; }
 
    .kontak-row-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 4px;
    }
 
    .kontak-name {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        display: flex; align-items: center; gap: 7px;
        transition: color .15s;
    }
    .kontak-row:hover .kontak-name { color: #e11d48; }
 
    .unread-dot {
        width: 7px; height: 7px;
        background: #3b82f6;
        border-radius: 50%;
        box-shadow: 0 0 0 2px rgba(59,130,246,.2);
        flex-shrink: 0;
    }
 
    .kontak-time {
        font-size: 10px;
        font-weight: 600;
        color: #94a3b8;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 2px 7px;
        white-space: nowrap;
    }
 
    .kontak-subject {
        font-size: 12px;
        font-weight: 400;
        color: #64748b;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
 
    /* Empty state */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: #fafafa;
        border-radius: 16px;
        border: 1.5px dashed #e2e8f0;
        flex: 1;
    }
    .empty-state-icon { font-size: 32px; opacity: .35; margin-bottom: 8px; }
    .empty-state-text { font-size: 12px; font-weight: 600; color: #94a3b8; }
 
    /* Panel title icon colors */
    .pti-blue   { background: #eff6ff; }
    .pti-cyan   { background: #ecfeff; }
    .pti-rose   { background: #fff1f2; }
 
    /* Stagger animation */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .stat-card  { animation: fadeUp .4s ease both; }
    .stat-card:nth-child(1) { animation-delay: .05s; }
    .stat-card:nth-child(2) { animation-delay: .08s; }
    .stat-card:nth-child(3) { animation-delay: .11s; }
    .stat-card:nth-child(4) { animation-delay: .14s; }
    .stat-card:nth-child(5) { animation-delay: .17s; }
    .stat-card:nth-child(6) { animation-delay: .20s; }
    .stat-card:nth-child(7) { animation-delay: .23s; }
    .stat-card:nth-child(8) { animation-delay: .26s; }
 
    .panel { animation: fadeUp .45s ease both; }
    .panel:nth-child(1) { animation-delay: .32s; }
    .panel:nth-child(2) { animation-delay: .38s; }
    .panel:nth-child(3) { animation-delay: .44s; }
</style>
 
<div class="dash-root">
<div class="dash-wrap">
 
{{-- Stats Grid --}}
<p class="section-eyebrow">Ringkasan</p>
<div class="stats-grid">
    @foreach([
        ['label'=>'Total Mahasiswa','value'=>$stats['mahasiswa'],'icon'=>'👨‍🎓','c'=>'blue','link'=>'/admin/users'],
        ['label'=>'Sedang Magang','value'=>$stats['magang'],'icon'=>'🏢','c'=>'amber','link'=>'/admin/users?status=Magang'],
        ['label'=>'Sudah Bekerja','value'=>$stats['bekerja'],'icon'=>'💼','c'=>'green','link'=>'/admin/users?status=Bekerja'],
        ['label'=>'Alumni','value'=>$stats['alumni'],'icon'=>'🎓','c'=>'purple','link'=>'/admin/users?status=Alumni'],
        ['label'=>'Total Artikel','value'=>$stats['posts'],'icon'=>'📝','c'=>'cyan','link'=>'/admin/posts'],
        ['label'=>'Total Komentar','value'=>$stats['comments'],'icon'=>'💬','c'=>'pink','link'=>'/admin/posts'],
        ['label'=>'Lowongan Aktif','value'=>$stats['lowongan'],'icon'=>'💼','c'=>'teal','link'=>'/admin/lowongan'],
        ['label'=>'Pesan Belum Dibaca','value'=>$stats['kontak'],'icon'=>'📬','c'=>'red','link'=>'/admin/kontak'],
    ] as $s)
    <a href="{{ $s['link'] }}" class="stat-card c-{{ $s['c'] }}">
        <div class="stat-top">
            <div class="stat-icon c-{{ $s['c'] }}">{{ $s['icon'] }}</div>
            <div class="stat-arrow">
                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 10L10 2M10 2H4M10 2v6"/>
                </svg>
            </div>
        </div>
        <div>
            <div class="stat-value">{{ $s['value'] }}</div>
            <div class="stat-label c-{{ $s['c'] }}">{{ $s['label'] }}</div>
        </div>
    </a>
    @endforeach
</div>
 
{{-- Alerts --}}
@if($stats['testi_pending'] > 0 || $stats['kontak'] > 0)
<p class="section-eyebrow">Notifikasi</p>
<div class="alerts-grid">
    @if($stats['testi_pending'] > 0)
    <a href="/admin/testimoni" class="alert-banner amber">
        <div class="alert-icon-wrap">⏳</div>
        <div>
            <p class="alert-title">{{ $stats['testi_pending'] }} Testimoni Menunggu Persetujuan</p>
            <p class="alert-sub">Klik di sini untuk mereview →</p>
        </div>
    </a>
    @endif
    @if($stats['kontak'] > 0)
    <a href="/admin/kontak" class="alert-banner blue">
        <div class="alert-icon-wrap">📬</div>
        <div>
            <p class="alert-title">{{ $stats['kontak'] }} Pesan Kontak Belum Dibaca</p>
            <p class="alert-sub">Klik di sini untuk membaca →</p>
        </div>
    </a>
    @endif
</div>
@endif
 
{{-- Panels --}}
<p class="section-eyebrow">Aktivitas Terkini</p>
<div class="panels-grid">
 
    {{-- User terbaru --}}
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">
                <span class="panel-title-icon pti-blue">👨‍🎓</span>
                User Terbaru
            </h3>
            <a href="/admin/users" class="panel-link blue">Lihat Semua</a>
        </div>
        <div>
            @foreach($latestUsers as $u)
            <a href="/admin/users/{{ $u->id }}" class="user-row">
                <img src="{{ $u->avatar ? asset($u->avatar) : asset('img/avatar_default.png') }}" class="user-avatar" alt="">
                <div style="flex:1;min-width:0;">
                    <p class="user-name">{{ $u->name }}</p>
                    <p class="user-sub">{{ $u->prodi ?? 'User Baru' }}</p>
                </div>
                <span class="role-badge {{ $u->isAdmin() ? 'admin' : 'user' }}">{{ $u->role }}</span>
            </a>
            @endforeach
        </div>
    </div>
 
    {{-- Artikel terbaru --}}
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">
                <span class="panel-title-icon pti-cyan">📝</span>
                Artikel Terbaru
            </h3>
            <a href="/admin/posts" class="panel-link cyan">Lihat Semua</a>
        </div>
        <div>
            @foreach($latestPosts as $p)
            <div class="post-card">
                <p class="post-title">{{ $p->title }}</p>
                <div class="post-meta">
                    <div class="post-avatar-initial">{{ strtoupper(substr($p->author->name,0,1)) }}</div>
                    <p class="post-author">{{ $p->author->name }}</p>
                    <span class="post-dot">·</span>
                    <p class="post-time">{{ $p->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
 
    {{-- Pesan kontak --}}
    <div class="panel">
        <div class="panel-header">
            <h3 class="panel-title">
                <span class="panel-title-icon pti-rose">📬</span>
                Pesan Terbaru
            </h3>
            <a href="/admin/kontak" class="panel-link rose">Lihat Semua</a>
        </div>
        <div style="flex:1;display:flex;flex-direction:column;">
            @forelse($latestKontak as $k)
            <a href="/admin/kontak/{{ $k->id }}" class="kontak-row {{ !$k->is_read ? 'unread' : 'read' }}">
                <div class="kontak-row-top">
                    <p class="kontak-name">
                        {{ $k->name }}
                        @if(!$k->is_read)<span class="unread-dot"></span>@endif
                    </p>
                    <span class="kontak-time">{{ $k->created_at->diffForHumans() }}</span>
                </div>
                <p class="kontak-subject">{{ $k->subject }}</p>
            </a>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <p class="empty-state-text">Belum ada pesan masuk</p>
            </div>
            @endforelse
        </div>
    </div>
 
</div>
</div>
</div>
 
</x-admin-layout>