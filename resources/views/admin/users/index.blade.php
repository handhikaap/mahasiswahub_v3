<x-admin-layout>
<x-slot name="header">Manajemen Mahasiswa & User</x-slot>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap');

    .um-root {
        font-family: 'DM Sans', sans-serif;
    }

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

    /* ══════════════════════════════
       WRAPPER CARD
    ══════════════════════════════ */
    .um-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,.055);
        box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 10px 32px rgba(0,0,0,.05);
        overflow: hidden;
        animation: fadeUp .4s ease both;
    }
    @keyframes fadeUp {
        from { opacity:0; transform:translateY(14px); }
        to   { opacity:1; transform:translateY(0); }
    }

    /* ══════════════════════════════
       FILTER BAR
    ══════════════════════════════ */
    .filter-bar {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
    }
    .search-icon {
        position: absolute;
        inset-y: 0; left: 13px;
        display: flex; align-items: center;
        font-size: 14px;
        pointer-events: none;
        color: #94a3b8;
    }
    .search-input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #1e293b;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
    }
    .search-input::placeholder { color: #cbd5e1; }
    .search-input:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(147,197,253,.2);
    }

    .filter-select {
        padding: 9px 14px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #475569;
        outline: none;
        cursor: pointer;
        transition: border-color .15s, box-shadow .15s;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        padding-right: 30px;
    }
    .filter-select:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(147,197,253,.2);
    }

    .btn-search {
        padding: 9px 22px;
        background: linear-gradient(135deg, #2563eb 0%, #0891b2 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(37,99,235,.25);
        transition: transform .15s, box-shadow .15s;
        letter-spacing: .01em;
    }
    .btn-search:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(37,99,235,.32);
    }
    .btn-search:active { transform: translateY(0); }

    .btn-reset {
        padding: 9px 18px;
        background: #fff;
        color: #64748b;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        font-family: 'DM Sans', sans-serif;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s, color .15s;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
        display: inline-flex; align-items: center;
    }
    .btn-reset:hover { background: #f8fafc; color: #334155; }

    /* ══════════════════════════════
       TABLE
    ══════════════════════════════ */
    .um-table-wrap { overflow-x: auto; }

    .um-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .um-table thead tr {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
    }

    .um-table th {
        padding: 13px 20px;
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #94a3b8;
        white-space: nowrap;
    }
    .um-table th:last-child { text-align: right; }
    .um-table th.center    { text-align: center; }

    .um-table tbody tr {
        border-bottom: 1px solid #f8fafc;
        transition: background .12s;
        animation: fadeUp .35s ease both;
    }
    .um-table tbody tr:last-child { border-bottom: none; }
    .um-table tbody tr:hover { background: #f0f7ff; }

    /* Stagger rows */
    .um-table tbody tr:nth-child(1)  { animation-delay: .04s; }
    .um-table tbody tr:nth-child(2)  { animation-delay: .07s; }
    .um-table tbody tr:nth-child(3)  { animation-delay: .10s; }
    .um-table tbody tr:nth-child(4)  { animation-delay: .13s; }
    .um-table tbody tr:nth-child(5)  { animation-delay: .16s; }
    .um-table tbody tr:nth-child(6)  { animation-delay: .19s; }
    .um-table tbody tr:nth-child(7)  { animation-delay: .22s; }
    .um-table tbody tr:nth-child(8)  { animation-delay: .25s; }
    .um-table tbody tr:nth-child(9)  { animation-delay: .28s; }
    .um-table tbody tr:nth-child(10) { animation-delay: .31s; }

    .um-table td { padding: 14px 20px; vertical-align: middle; }

    /* Row number */
    .row-num {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 12px;
        font-weight: 700;
        color: #cbd5e1;
        min-width: 28px;
    }

    /* User cell */
    .user-cell { display: flex; align-items: center; gap: 14px; }
    .user-avatar {
        width: 42px; height: 42px;
        border-radius: 14px;
        object-fit: cover;
        border: 2px solid #f1f5f9;
        box-shadow: 0 2px 8px rgba(0,0,0,.07);
        transition: border-color .15s, transform .15s;
        flex-shrink: 0;
    }
    tr:hover .user-avatar { border-color: #bfdbfe; transform: scale(1.04); }

    .user-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        line-height: 1.2;
        transition: color .12s;
    }
    tr:hover .user-name { color: #2563eb; }

    .user-email {
        font-size: 11px;
        font-weight: 400;
        color: #94a3b8;
        margin-top: 2px;
        font-style: italic;
    }

    /* Kampus cell */
    .kampus-name { font-weight: 600; color: #334155; font-size: 12.5px; line-height: 1.3; }
    .kampus-sub  { font-size: 11px; color: #94a3b8; font-weight: 400; margin-top: 2px; }

    /* Status badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 10px;
        border: 1px solid;
        white-space: nowrap;
        letter-spacing: .02em;
    }

    /* Role badge */
    .role-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 60px;
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: 5px 11px;
        border-radius: 8px;
        border: 1px solid;
    }
    .role-admin { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
    .role-user  { background: #f8fafc; border-color: #e2e8f0; color: #64748b; }

    /* Action cell */
    .actions { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }

    .act-btn {
        width: 34px; height: 34px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 15px;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        transition: transform .15s, box-shadow .15s, background .12s, border-color .12s;
        line-height: 1;
    }
    .act-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.1); }

    .act-btn.edit:hover  { background: #fffbeb; border-color: #fde68a; }
    .act-btn.role:hover  { background: #eff6ff; border-color: #bfdbfe; }
    .act-btn.del:hover   { background: #fef2f2; border-color: #fecaca; }

    /* Empty state */
    .empty-state {
        padding: 80px 24px;
        text-align: center;
    }
    .empty-icon { font-size: 48px; opacity: .25; margin-bottom: 16px; display: block; filter: grayscale(1); }
    .empty-title { font-family: 'Bricolage Grotesque', sans-serif; font-size: 15px; font-weight: 700; color: #64748b; }
    .empty-sub { font-size: 12px; color: #94a3b8; margin-top: 6px; }

    /* Pagination wrap */
    .pagination-wrap {
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }
</style>

<div class="um-root">
    <p class="section-eyebrow">Daftar Pengguna</p>

    <div class="um-card">
        {{-- Filter Bar --}}
        <div class="filter-bar">
            <form method="GET" style="display:contents;">
                <div class="search-wrap">
                    <span class="search-icon" style="top: 50%; transform: translateY(-50%); height: auto;">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIM..." class="search-input">
                </div>

                <select name="status" class="filter-select">
                    <option value="">Semua Status</option>
                    @foreach(['Aktif','Magang','Bekerja','Alumni'] as $s)
                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
                    @endforeach
                </select>

                <select name="role" class="filter-select">
                    <option value="">Semua Role</option>
                    <option value="user"  @selected(request('role')==='user')>User</option>
                    <option value="admin" @selected(request('role')==='admin')>Admin</option>
                </select>

                <button type="submit" class="btn-search">Cari</button>

                @if(request()->hasAny(['search','status','role','angkatan']))
                <a href="/admin/users" class="btn-reset">Reset</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="um-table-wrap">
            <table class="um-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mahasiswa</th>
                        <th>Kampus</th>
                        <th>Status</th>
                        <th class="center">Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td><span class="row-num">{{ $loop->iteration }}</span></td>

                        <td>
                            <div class="user-cell">
                                <img src="{{ $u->avatar ? asset($u->avatar) : asset('img/avatar_default.png') }}"
                                    class="user-avatar" alt="{{ $u->name }}">
                                <div>
                                    <p class="user-name">{{ $u->name }}</p>
                                    <p class="user-email">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td>
                            <p class="kampus-name">{{ $u->kampus ?? '—' }}</p>
                            <p class="kampus-sub">{{ $u->prodi ?? '—' }}{{ $u->angkatan ? ' · '.$u->angkatan : '' }}</p>
                        </td>

                        <td>
                            <span class="status-badge {{ $u->status_color }}">
                                <span>{{ $u->status_icon }}</span>{{ $u->status ?? '—' }}
                            </span>
                        </td>

                        <td style="text-align:center;">
                            <span class="role-badge {{ $u->isAdmin() ? 'role-admin' : 'role-user' }}">
                                {{ $u->role }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                {{-- Edit --}}
                                <a href="/admin/users/{{ $u->id }}/edit"
                                    class="act-btn edit" title="Edit">✏️</a>

                                {{-- Toggle Role --}}
                                <form action="/admin/users/{{ $u->id }}/toggle-role" method="POST" style="margin:0;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="act-btn role"
                                        title="Jadikan {{ $u->isAdmin() ? 'User' : 'Admin' }}">
                                        {{ $u->isAdmin() ? '👤' : '🛡️' }}
                                    </button>
                                </form>

                                {{-- Delete --}}
                                @if(!$u->isAdmin() || \App\Models\User::where('role','admin')->count() > 1)
                                <form action="/admin/users/{{ $u->id }}" method="POST" style="margin:0;"
                                    onsubmit="return confirm('Yakin ingin menghapus user ini secara permanen?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act-btn del" title="Hapus Permanen">🗑️</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <span class="empty-icon">🔍</span>
                                <p class="empty-title">Tidak ada user ditemukan.</p>
                                <p class="empty-sub">Coba ubah kata kunci atau filter status / role di atas.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
        <div class="pagination-wrap">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

</x-admin-layout>