@props(['header' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $header ?? 'Admin' }} — MahasiswaHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('style')
    <style>
        body { font-family:'Plus Jakarta Sans',sans-serif; }
        .sidebar-link { display:flex; align-items:center; gap:0.75rem; padding:0.625rem 1rem; border-radius:0.75rem; font-size:0.875rem; font-weight:500; transition:all 0.2s; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 antialiased" x-data="{ sideOpen: true }">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside x-show="sideOpen" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 flex flex-col shadow-2xl">
        <div class="p-5 border-b border-slate-800 flex items-center gap-3">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center">
                <span class="text-white font-black text-xs">MH</span>
            </div>
            <div>
                <span class="text-white font-bold text-sm">MahasiswaHub</span>
                <p class="text-cyan-400 text-xs font-semibold">Admin Panel</p>
            </div>
        </div>
        <div class="p-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('img/avatar_default.png') }}"
                    class="w-10 h-10 rounded-xl object-cover ring-2 ring-blue-500/30" alt="">
                <div class="min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                    <span class="text-xs bg-blue-600 text-white px-2 py-0.5 rounded-full font-semibold">Admin</span>
                </div>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2">Overview</p>
            <a href="/admin" class="sidebar-link {{ request()->is('admin') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">📊 Dashboard</a>

            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2 mt-3">Manajemen</p>
            <a href="/admin/users" class="sidebar-link {{ request()->is('admin/users*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">👨‍🎓 Mahasiswa & User</a>
            <a href="/admin/posts" class="sidebar-link {{ request()->is('admin/posts*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">📝 Artikel</a>
            <a href="/admin/kategori" class="sidebar-link {{ request()->is('admin/kategori*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">🏷️ Topik / Kategori</a>
            <a href="/admin/lowongan" class="sidebar-link {{ request()->is('admin/lowongan*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">💼 Lowongan</a>
            <a href="/admin/events" class="sidebar-link {{ request()->is('admin/events*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">📅 Events</a>

            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2 mt-3">Konten</p>
            <a href="/admin/testimoni" class="sidebar-link {{ request()->is('admin/testimoni*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                💬 Testimoni
                @php $pending = \App\Models\Testimonial::where('is_approved',false)->count(); @endphp
                @if($pending > 0)<span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $pending }}</span>@endif
            </a>
            <a href="/admin/kontak" class="sidebar-link {{ request()->is('admin/kontak*') ? 'bg-white/15 text-white' : 'text-slate-400 hover:bg-white/10 hover:text-white' }}">
                📬 Pesan Kontak
                @php $unread = \App\Models\Contact::where('is_read',false)->count(); @endphp
                @if($unread > 0)<span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $unread }}</span>@endif
            </a>

            <div class="border-t border-slate-800 pt-4 mt-4 space-y-1">
                <a href="/" class="sidebar-link text-slate-400 hover:bg-white/10 hover:text-white">🌐 Ke Website</a>
                <form method="POST" action="/logout">@csrf
                    <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-white/10 hover:text-red-300">🚪 Keluar</button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col" :class="sideOpen ? 'lg:ml-64' : ''">
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 px-6 py-4 flex items-center gap-4 shadow-sm">
            <button @click="sideOpen = !sideOpen" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-bold text-slate-800 flex-1">{{ $header ?? 'Admin Panel' }}</h1>
            <span class="text-xs text-slate-400 hidden sm:block">{{ now()->format('d F Y') }}</span>
        </header>

        <main class="flex-1 p-6">
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 mb-6 flex items-center gap-3 text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 flex items-center gap-3 text-sm font-medium">
                ❌ {{ session('error') }}
            </div>
            @endif
            {{ $slot }}
        </main>
    </div>

    <div x-show="sideOpen" @click="sideOpen=false" class="fixed inset-0 bg-black/40 z-30 lg:hidden" x-transition></div>
</div>

@stack('script')
</body>
</html>
