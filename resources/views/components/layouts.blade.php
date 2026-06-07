<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MahasiswaHub' }} — MahasiswaHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @stack('style')
    <style>
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#f8fafc; }
        .gradient-hero { background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 40%,#0ea5e9 100%); }
        .card-hover { transition:all 0.3s ease; }
        .card-hover:hover { transform:translateY(-4px); box-shadow:0 20px 40px rgba(0,0,0,.10); }
        .nav-glass { backdrop-filter:blur(12px); background:rgba(15,23,42,.95); }
        .status-badge { font-size:.7rem; font-weight:600; letter-spacing:.05em; }
        .line-clamp-1 { overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical; }
        .line-clamp-2 { overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical; }
        .line-clamp-3 { overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical; }
        /* Reading progress */
        #reading-progress { position:fixed;top:0;left:0;height:3px;background:linear-gradient(90deg,#3b82f6,#06b6d4);width:0%;z-index:9999;transition:width .1s; }
        /* Toast */
        #toast-container { position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem; }
        .toast { display:flex;align-items:center;gap:.75rem;padding:.875rem 1.25rem;border-radius:1rem;background:white;box-shadow:0 10px 40px rgba(0,0,0,.15);border-left:4px solid #3b82f6;font-size:.875rem;font-weight:500;animation:slideIn .3s ease; }
        .toast.success { border-color:#10b981; }
        .toast.error   { border-color:#ef4444; }
        @keyframes slideIn { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }
        @keyframes slideOut { from{transform:translateX(0);opacity:1} to{transform:translateX(100%);opacity:0} }
        /* Skeleton */
        .skeleton { background:linear-gradient(90deg,#f1f5f9 25%,#e2e8f0 50%,#f1f5f9 75%);background-size:200% 100%;animation:shimmer 1.5s infinite; }
        @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
        /* Back to top */
        #back-to-top { position:fixed;bottom:5rem;right:1.5rem;z-index:998;width:2.75rem;height:2.75rem;background:white;border-radius:50%;box-shadow:0 4px 20px rgba(0,0,0,.15);display:flex;align-items:center;justify-content:center;cursor:pointer;opacity:0;transition:all .3s;border:1px solid #e2e8f0; }
        #back-to-top.visible { opacity:1; }
        /* Search autocomplete */
        #autocomplete-results { position:absolute;top:100%;left:0;right:0;background:white;border-radius:0 0 1rem 1rem;box-shadow:0 20px 40px rgba(0,0,0,.15);border:1px solid #e2e8f0;border-top:none;z-index:1000;overflow:hidden;display:none; }
        #autocomplete-results.open { display:block; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

{{-- Reading Progress --}}
<div id="reading-progress"></div>

{{-- Toast Container --}}
<div id="toast-container"></div>

{{-- Back to Top --}}
<button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Kembali ke atas">
    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
</button>

<div x-data="{ mobileOpen:false }">
    <!-- NAVBAR -->
    <nav class="nav-glass sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center gap-4">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-2.5 flex-shrink-0">
                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-sm">MH</span>
                    </div>
                    <span class="text-white font-bold text-lg hidden sm:block">Mahasiswa<span class="text-cyan-400">Hub</span></span>
                </a>

                {{-- Global Search --}}
                <div class="flex-1 max-w-sm hidden md:block relative" x-data="searchBox()">
                    <div class="relative">
                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" x-model="query" @input.debounce.300ms="search()" @focus="open=true" @click.outside="open=false"
                            @keydown.enter="if(query.length>=2) window.location='/search?q='+encodeURIComponent(query)"
                            placeholder="Cari mahasiswa, artikel, lowongan..."
                            class="w-full bg-white/10 border border-white/20 text-white placeholder-slate-400 rounded-xl pl-9 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:bg-white/20 transition-all">
                    </div>
                    <div id="autocomplete-results" :class="open && results.length > 0 ? 'open' : ''">
                        <template x-for="r in results" :key="r.url">
                            <a :href="r.url" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                <template x-if="r.avatar">
                                    <img :src="r.avatar" class="w-7 h-7 rounded-full object-cover">
                                </template>
                                <template x-if="!r.avatar">
                                    <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <template x-if="r.type==='artikel'"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"/></svg></template>
                                        <template x-if="r.type!=='artikel'"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></template>
                                    </div>
                                </template>
                                <div>
                                    <p class="text-sm font-medium text-slate-800" x-text="r.title"></p>
                                    <p class="text-xs text-slate-400 capitalize" x-text="r.type"></p>
                                </div>
                            </a>
                        </template>
                        <a x-show="query.length>=2" :href="'/search?q='+encodeURIComponent(query)"
                            class="block px-4 py-2.5 text-sm text-blue-600 font-medium hover:bg-blue-50 border-t border-slate-100 text-center">
                            Lihat semua hasil untuk "<span x-text="query"></span>" →
                        </a>
                    </div>
                </div>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-1 ml-auto">
                    @foreach([['/',  'Home'],['/mahasiswa','Mahasiswa'],['/artikel','Artikel'],['/lowongan','Lowongan'],['/event','Event'],['/contact','Kontak']] as [$href,$label])
                    <a href="{{ $href }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-all
                        {{ (request()->is(ltrim($href,'/')) || ($href=='/'&&request()->is('/')))
                            ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>

                {{-- Auth --}}
                <div class="hidden md:flex items-center gap-2">
                    @auth
                    {{-- Notifikasi Bell --}}
                    <div class="relative" x-data="notifBell()">
                        <button @click="open=!open; markRead()" class="relative w-9 h-9 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-all text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span x-show="count > 0" x-text="count > 9 ? '9+' : count"
                                class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold"></span>
                        </button>
                        <div x-show="open" @click.outside="open=false" x-transition
                            class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <p class="font-bold text-slate-800 text-sm">Notifikasi</p>
                                <a href="/notifikasi" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada notifikasi</div>
                                </template>
                                <template x-for="n in notifications" :key="n.id">
                                    <a :href="'/notifikasi/'+n.id+'/baca'" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors" :class="!n.is_read ? 'bg-blue-50' : ''">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                            :class="n.type==='comment' ? 'bg-blue-100' : n.type==='like' ? 'bg-red-100' : 'bg-green-100'">
                                            <template x-if="n.type==='comment'"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg></template>
                                            <template x-if="n.type==='like'"><svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg></template>
                                            <template x-if="n.type!=='comment' && n.type!=='like'"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></template>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-slate-800" x-text="n.title"></p>
                                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-2" x-text="n.message"></p>
                                        </div>
                                        <div x-show="!n.is_read" class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1.5"></div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- User Dropdown --}}
                    <div class="relative" x-data="{ open:false }">
                        <button @click="open=!open" class="flex items-center gap-2 py-1.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 transition-all">
                            <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('img/avatar_default.png') }}"
                                class="w-8 h-8 rounded-full object-cover ring-2 ring-cyan-400" alt="">
                            <span class="text-white text-sm font-medium max-w-24 truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" @click.outside="open=false" x-transition
                            class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-slate-100">
                                <p class="text-xs text-slate-500">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                            </div>
                            <a href="/mahasiswa/{{ Auth::user()->username }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Profil Publik</a>
                            <a href="/profile" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Edit Profil</a>
                            <a href="/dashboard" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Dashboard</a>
                            <a href="/dashboard/bookmarks" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Bookmark</a>
                            @if(Auth::user()->isAdmin())
                            <a href="/admin" class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Admin Panel</a>
                            @endif
                            <div class="border-t border-slate-100">
                                <form method="POST" action="/logout">@csrf
                                    <button class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <a href="/login" class="text-sm text-slate-300 hover:text-white font-medium">Masuk</a>
                    <a href="/register" class="text-sm bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-4 py-2 rounded-xl font-semibold hover:opacity-90 shadow-lg">Daftar</a>
                    @endauth
                </div>

                {{-- Mobile Burger --}}
                <button @click="mobileOpen=!mobileOpen" class="md:hidden text-slate-300 p-2 rounded-lg hover:bg-white/10 ml-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden border-t border-white/10 px-4 py-4 space-y-1">
            {{-- Mobile Search --}}
            <form action="/search" class="mb-3 relative">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" placeholder="Cari..." class="w-full bg-white/10 border border-white/20 text-white placeholder-slate-400 rounded-xl pl-9 pr-4 py-2 text-sm focus:outline-none">
            </form>
            @foreach([['/',  'Home'],['/mahasiswa','Mahasiswa'],['/artikel','Artikel'],['/lowongan','Lowongan'],['/event','Event'],['/contact','Kontak']] as [$href,$label])
            <a href="{{ $href }}" class="block px-3 py-2.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white text-sm font-medium">{{ $label }}</a>
            @endforeach
            <div class="pt-2 border-t border-white/10 space-y-1">
                @auth
                <a href="/notifikasi" class="block px-3 py-2.5 rounded-xl text-slate-300 text-sm font-medium hover:bg-white/10">Notifikasi</a>
                <a href="/dashboard" class="block px-3 py-2.5 rounded-xl text-cyan-400 text-sm font-medium">Dashboard</a>
                @if(Auth::user()->isAdmin())
                <a href="/admin" class="block px-3 py-2.5 rounded-xl text-red-400 text-sm font-medium">Admin Panel</a>
                @endif
                <form method="POST" action="/logout">@csrf
                    <button class="block w-full text-left px-3 py-2.5 rounded-xl text-red-400 text-sm font-medium">Keluar</button>
                </form>
                @else
                <a href="/login" class="block px-3 py-2.5 rounded-xl text-slate-300 text-sm font-medium">Masuk</a>
                <a href="/register" class="block px-3 py-2.5 rounded-xl text-cyan-400 text-sm font-semibold">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash Toast --}}
    @if(session('success'))
    <script>document.addEventListener('DOMContentLoaded',()=>showToast('{{ session('success') }}','success'))</script>
    @endif

    <main>{{ $slot }}</main>

    <!-- FOOTER -->
    <!-- FOOTER -->
    <footer class="text-slate-400 mt-16 relative overflow-hidden" style="background-color: #0b1120; border-top: 1px solid rgba(255,255,255,0.05);">
        {{-- Decorative background glow --}}
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-cyan-500 to-transparent opacity-30"></div>
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-48 rounded-full pointer-events-none" style="background-color: rgba(59,130,246,0.1); filter: blur(64px);"></div>

        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-sm tracking-wider">MH</span>
                    </div>
                    <span class="text-white font-bold text-xl tracking-tight">MahasiswaHub</span>
                </div>
                <p class="text-sm leading-loose text-slate-400">Platform komunitas mahasiswa terlengkap di Indonesia untuk berbagi pengalaman, membangun portofolio, dan mendapatkan informasi karir terbaik.</p>
                
                {{-- Social Icons --}}
                <div class="flex items-center gap-4 mt-6">
                    <a href="#" class="w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all shadow-sm" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all shadow-sm" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold mb-5 tracking-wide text-sm uppercase">Navigasi</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="/mahasiswa" class="text-slate-400 hover:text-white transition-all inline-block" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'">Direktori Mahasiswa</a></li>
                    <li><a href="/artikel" class="text-slate-400 hover:text-white transition-all inline-block" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'">Artikel & Blog</a></li>
                    <li><a href="/lowongan" class="text-slate-400 hover:text-white transition-all inline-block" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'">Lowongan Karir</a></li>
                    <li><a href="/search" class="text-slate-400 hover:text-white transition-all inline-block" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'">Pencarian</a></li>
                    <li><a href="/event" class="text-slate-400 hover:text-white transition-all inline-block" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'">Event & Agenda</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-5 tracking-wide text-sm uppercase">Status User</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="/mahasiswa?status=Aktif" class="text-slate-400 hover:text-white transition-all flex items-center gap-2" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Aktif Kuliah</a></li>
                    <li><a href="/mahasiswa?status=Magang" class="text-slate-400 hover:text-white transition-all flex items-center gap-2" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Sedang Magang</a></li>
                    <li><a href="/mahasiswa?status=Bekerja" class="text-slate-400 hover:text-white transition-all flex items-center gap-2" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Sudah Bekerja</a></li>
                    <li><a href="/mahasiswa?status=Alumni" class="text-slate-400 hover:text-white transition-all flex items-center gap-2" style="transform: translateX(0);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='translateX(0)'"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>Alumni</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-5 tracking-wide text-sm uppercase">Topik Populer</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="/topik/pengalaman-magang" class="text-slate-400 hover:text-cyan-400 transition-colors">Pengalaman Magang</a></li>
                    <li><a href="/topik/teknologi-programming" class="text-slate-400 hover:text-cyan-400 transition-colors">Teknologi & Programming</a></li>
                    <li><a href="/topik/karir-networking" class="text-slate-400 hover:text-cyan-400 transition-colors">Karir & Networking</a></li>
                    <li><a href="/topik/beasiswa-lomba" class="text-slate-400 hover:text-cyan-400 transition-colors">Beasiswa & Perlombaan</a></li>
                </ul>
            </div>
        </div>

        <div class="relative z-10" style="border-top: 1px solid rgba(255,255,255,0.05);">
            <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500 font-medium">
                    &copy; {{ date('Y') }} MahasiswaHub. Hak Cipta Dilindungi.
                </p>
                <div class="flex items-center gap-6 text-xs text-slate-500 font-medium">
                    <a href="/privacy" class="hover:text-slate-300 transition-colors">Kebijakan Privasi</a>
                    <a href="/terms" class="hover:text-slate-300 transition-colors">Syarat & Ketentuan</a>
                    <a href="/contact" class="hover:text-slate-300 transition-colors">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </footer>
</div>

@stack('script')
<script>
// ── Toast System ──────────────────────────────────────────────────────────
function showToast(msg, type='success', duration=4000) {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type==='success'?'✅':'❌'}</span><span>${msg}</span>`;
    c.appendChild(t);
    setTimeout(() => { t.style.animation='slideOut .3s ease forwards'; setTimeout(()=>t.remove(),300); }, duration);
}

// ── Reading Progress ──────────────────────────────────────────────────────
const bar = document.getElementById('reading-progress');
if (bar) {
    window.addEventListener('scroll', () => {
        const s = document.documentElement;
        const pct = (s.scrollTop / (s.scrollHeight - s.clientHeight)) * 100;
        bar.style.width = pct + '%';
    });
}

// ── Back to Top ───────────────────────────────────────────────────────────
const btt = document.getElementById('back-to-top');
window.addEventListener('scroll', () => {
    btt?.classList.toggle('visible', window.scrollY > 300);
});

// ── Alpine Search Box ─────────────────────────────────────────────────────
function searchBox() {
    return {
        query: '', results: [], open: false,
        async search() {
            if (this.query.length < 2) { this.results = []; return; }
            const r = await fetch(`/search/autocomplete?q=${encodeURIComponent(this.query)}`);
            const d = await r.json();
            this.results = [...(d.posts||[]), ...(d.users||[])];
            this.open = true;
        }
    };
}

// ── Alpine Notif Bell ─────────────────────────────────────────────────────
function notifBell() {
    return {
        open: false, count: 0, notifications: [],
        isAuth: {{ auth()->check() ? 'true' : 'false' }},
        async init() {
            if (!this.isAuth) return;
            try {
                const r = await fetch('/notifikasi/count', {headers:{'X-Requested-With':'XMLHttpRequest'}});
                if (!r.ok) return;
                const d = await r.json();
                this.count = d.count || 0;
            } catch(e) { /* silent fail */ }
        },
        async markRead() {
            if (!this.isAuth) return;
            try {
                const r = await fetch('/notifikasi?json=1', {headers:{'X-Requested-With':'XMLHttpRequest'}});
                if (!r.ok) return;
                const d = await r.json();
                this.notifications = d.data || [];
                this.count = 0;
            } catch(e) { /* silent fail */ }
        }
    };
}
</script>
</body>
</html>
