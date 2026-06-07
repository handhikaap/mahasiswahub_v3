<!DOCTYPE html>
<html lang="id" x-data="{ dark: localStorage.getItem('dark')==='true', sideOpen: window.innerWidth>=1024 }" :class="{'dark':dark}" x-init="$watch('dark',v=>localStorage.setItem('dark',v))">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — MahasiswaHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('style')
    <style>
        body { font-family:'Plus Jakarta Sans',sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200; }
        .sidebar-link:hover { @apply bg-white/10 text-white; }
        .sidebar-link.active { @apply bg-white/15 text-white; }
        .sidebar-link:not(.active) { @apply text-slate-400; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 dark:bg-slate-900 antialiased">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside x-show="sideOpen" x-transition:enter="transition-transform duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 dark:bg-slate-950 flex flex-col shadow-2xl">
        {{-- Logo --}}
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <a href="/admin" class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-xs">MH</span>
                </div>
                <div>
                    <span class="text-white font-bold text-sm">MahasiswaHub</span>
                    <p class="text-cyan-400 text-xs font-semibold">Admin Panel</p>
                </div>
            </a>
        </div>

        {{-- Admin Info --}}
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

        {{-- Nav --}}
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2">Overview</p>
            <a href="/admin" class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2 mt-4">Manajemen</p>
            <a href="/admin/users" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Mahasiswa & User
            </a>
            <a href="/admin/posts" class="sidebar-link {{ request()->is('admin/posts*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Artikel
            </a>
            <a href="/admin/kategori" class="sidebar-link {{ request()->is('admin/kategori*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Topik / Kategori
            </a>
            <a href="/admin/lowongan" class="sidebar-link {{ request()->is('admin/lowongan*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Lowongan
            </a>

            <p class="text-xs text-slate-600 uppercase tracking-wider font-semibold px-4 py-2 mt-4">Konten</p>
            <a href="/admin/testimoni" class="sidebar-link {{ request()->is('admin/testimoni*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Testimoni
                @php $pending = \App\Models\Testimonial::where('is_approved',false)->count(); @endphp
                @if($pending > 0)
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pending }}</span>
                @endif
            </a>
            <a href="/admin/kontak" class="sidebar-link {{ request()->is('admin/kontak*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Pesan Kontak
                @php $unread = \App\Models\Contact::where('is_read',false)->count(); @endphp
                @if($unread > 0)
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $unread }}</span>
                @endif
            </a>

            <div class="border-t border-slate-800 pt-4 mt-4 space-y-1">
                <a href="/" class="sidebar-link">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Ke Website
                </a>
                <form method="POST" action="/logout">@csrf
                    <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:text-red-300">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col" :class="sideOpen ? 'lg:ml-64' : ''">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-6 py-4 flex items-center gap-4">
            <button @click="sideOpen = !sideOpen" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-bold text-slate-800 dark:text-slate-200 flex-1">{{ $header ?? 'Admin Panel' }}</h1>
            <button @click="dark = !dark" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400">
                <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
            <span class="text-xs text-slate-400 hidden sm:block">{{ now()->format('d F Y') }}</span>
        </header>

        <main class="flex-1 p-6">
            {{-- Flash messages --}}
            @if(session('success'))
            <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 rounded-xl p-4 mb-6 flex items-center gap-3">
                <span class="text-xl">✅</span> <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl p-4 mb-6 flex items-center gap-3">
                <span class="text-xl">❌</span> <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- Sidebar overlay (mobile) --}}
    <div x-show="sideOpen" @click="sideOpen=false" class="fixed inset-0 bg-black/50 z-30 lg:hidden" x-transition></div>
</div>

@stack('script')
</body>
</html>
