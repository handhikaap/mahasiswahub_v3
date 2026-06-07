<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — MahasiswaHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('style')
    <style>body { font-family:'Plus Jakarta Sans',sans-serif; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 antialiased">
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="hidden md:flex md:flex-col md:w-60 bg-slate-900 text-white fixed h-full z-30 overflow-y-auto">
        <div class="p-5 border-b border-slate-800">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-xs">MH</span>
                </div>
                <span class="font-bold">Mahasiswa<span class="text-cyan-400">Hub</span></span>
            </a>
        </div>
        <div class="p-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('img/avatar_default.png') }}"
                    class="w-10 h-10 rounded-xl object-cover ring-2 ring-cyan-500/30" alt="">
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->prodi ?? 'Mahasiswa' }}</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-3 py-2">Konten</p>
            <a href="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                📊 Dashboard
            </a>
            <a href="/dashboard/create" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                ✏️ Tulis Artikel
            </a>
            <a href="/dashboard/bookmarks" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('dashboard/bookmarks') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                🔖 Bookmark
            </a>
            <a href="/notifikasi" class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('notifikasi*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>🔔 Notifikasi</span>
                @php $unread = Auth::user()->unreadNotificationsCount(); @endphp
                @if($unread > 0)
                <span class="bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full font-bold">{{ $unread }}</span>
                @endif
            </a>

            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-3 py-2 mt-2">Profil</p>
            <a href="/profile" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('profile') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                👤 Profil & Portfolio
            </a>
            <a href="/mahasiswa/{{ Auth::user()->username }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
                🌐 Lihat Profil Publik
            </a>
            @if(Auth::user()->isAdmin())
            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-3 py-2 mt-2">Admin</p>
            <a href="/admin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400 hover:bg-slate-800 hover:text-red-300">
                🛡️ Admin Panel
            </a>
            @endif

            <div class="border-t border-slate-800 pt-3 mt-3 space-y-1">
                <a href="/" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white">
                    🌐 Ke Website
                </a>
                <form method="POST" action="/logout">@csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm font-medium text-red-400 hover:bg-slate-800 hover:text-red-300">
                        🚪 Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <div class="flex-1 md:ml-60">
        <header class="bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">{{ $header ?? 'Dashboard' }}</h2>
            <span class="text-xs text-slate-400 hidden sm:block">{{ now()->format('l, d F Y') }}</span>
        </header>

        @if(session('success'))
        <div class="mx-6 mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 text-sm flex items-center gap-2">
            ✅ {{ session('success') }}
        </div>
        @endif

        <main class="p-6">{{ $slot }}</main>
    </div>
</div>
@stack('script')
</body>
</html>
