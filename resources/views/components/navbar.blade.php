 <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">

        <!-- LEFT -->
        <div class="flex items-center">
          <div class="shrink-0">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg" class="size-8" />
          </div>

          <!-- MENU DESKTOP -->
          <div class="hidden md:block">
            <div class="ml-10 flex space-x-4">
            <x-my-nav-link href="/" :current="request()->is('home')">home</x-my-nav-link>
            <x-my-nav-link href="/posts" :current="request()->is('posts')">Blog</x-my-nav-link>
            <x-my-nav-link href="/about" :current="request()->is('about')">about</x-my-nav-link>
            <x-my-nav-link href="/contact" :current="request()->is('contact')">contact</x-my-nav-link>
            
            </div>
          </div>
        </div>

        <!-- RIGHT -->
        <div class="hidden md:block">
          <div class="ml-4 flex items-center">

            <!-- PROFILE DROPDOWN -->
            <div class="relative ml-3">
              @if(Auth::Check())
              <button 
                @click="openProfile = !openProfile"
                class="flex rounded-full focus:outline-none cursor-pointer"
              >
                <img 
                  src="{{ Auth::user()->avatar ? Auth::user()->avatar : asset('img/avatar_default.png') }}" alt="{{ Auth::user()->name }}"
                  class="size-8 rounded-full"
                >
                <div class="text-gray-300 ms-3 mt-2 text-sm">{{ Auth::User()->name }}</div>
              </button>
              <!-- DROPDOWN -->
              <div 
                x-show="openProfile"
                @click.outside="openProfile = false"
                x-transition
                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50"
              >
                <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                <a href="/dashboard" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                <form method="POST" action="/logout">
                  @csrf
                <button type="submit" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer">Logout</button>
                </form>
              </div>
              @else
              <a href="/login" class="text-sm text-gray-300">Login</a>
              <span> | </span>
              <a href="/register" class="text-sm text-gray-300">Register</a>
              @endif
            </div>

          </div>
        </div>

        <!-- MOBILE BUTTON -->
        <div class="md:hidden">
          <button 
            @click="openMobile = !openMobile"
            class="text-gray-400 hover:text-white focus:outline-none"
          >
            ☰
          </button>
        </div>

      </div>
    </div>

    <!-- MOBILE MENU -->
    <div 
      x-show="openMobile"
      x-transition
      class="md:hidden px-2 pt-2 pb-3 space-y-1"
    >
     <x-nav-link2 href="/" :current="request()->is('home')">home</x-nav-link2>
            <x-nav-link2 href="/posts" :current="request()->is('posts')">Blog</x-nav-link2>
            <x-nav-link2 href="/about" :current="request()->is('about')">about</x-nav-link2>
            <x-nav-link2 href="/contact" :current="request()->is('contact')">contact</x-nav-link2>

      <!-- PROFILE MOBILE -->
      <div class="border-t border-gray-700 pt-4">
@if(Auth::check())
        <div class="flex items-center px-3">
          <img 
            src="{{ Auth::user()->avatar ? Auth::user()->avatar : asset('img/avatar_default.png') }}" alt="{{ Auth::user()->name }}"
            class="size-10 rounded-full"
          >
          <div class="ml-3 text-white">
            <div class="text-sm font-medium">{{ Auth::User()->name }}</div>
            <div class="text-xs text-gray-400">{{ Auth::User()->email }}</div>
          </div>
        </div>
        <div class="mt-3 space-y-1 px-2">
          <a href="/profile" class="block text-gray-300 hover:bg-white/5 px-3 py-2 rounded-md">Profile</a>
          <a href="/dashboard" class="block text-gray-300 hover:bg-white/5 px-3 py-2 rounded-md">Dashboard</a>
          <form action="/logout" method="POST" >@csrf <button type="submit" class="block text-gray-300 hover:bg-white/5 px-3 py-2 rounded-md w-full text-start cursor-pointer">LogOut</button>
          </form>

        </div>
        @else
         <div class="mt-3 space-y-1 px-2 ">
           <a href="/login" class="text-sm text-gray-300 block mb-4">Login</a>
              <a href="/register" class="text-sm text-gray-300 block">Register</a>
          </div>
        @endif
      </div>
    </div>

  </nav>