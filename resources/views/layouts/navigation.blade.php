<nav class="bg-indigo-600 border-b border-indigo-700 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
    <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard')) : route('landing') }}" 
       class="text-white font-bold text-xl flex items-center">
        <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
        </svg>
        Mealbycafi SPK
    </a>
</div>

                <!-- Navigation Links -->
                <div class="hidden space-x-4 sm:-my-px sm:ml-10 sm:flex">
                    {{-- MENU USER --}}
                    @if(Auth::user()->role === 'user')
                        <x-nav-link href="{{ route('user.dashboard') }}" :active="request()->routeIs('user.dashboard')" class="text-white">
                            Dashboard User
                        </x-nav-link>
                        <x-nav-link href="{{ route('user.kuesioner.index') }}" :active="request()->routeIs('user.kuesioner.*')" class="text-white">
                            Kuesioner
                        </x-nav-link>
                        <x-nav-link href="{{ route('user.result.index') }}" :active="request()->routeIs('user.result.*')" class="text-white">
                            Hasil
                        </x-nav-link>
                        <x-nav-link :href="route('user.history.index')" :active="request()->routeIs('user.history.*')" class="text-white">
        {{ __('Riwayat Analisis') }}
    </x-nav-link>
                    @endif

                    {{-- MENU ADMIN --}}
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" class="text-white">
                            Dashboard Admin
                        </x-nav-link>
                        <x-nav-link href="{{ route('alternative.index') }}" :active="request()->routeIs('alternative.index')" class="text-white">
                            Alternatif
                        </x-nav-link>
                        <x-nav-link href="{{ route('criteria.index') }}" :active="request()->routeIs('criteria.index')" class="text-white">
                            Kriteria
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.ahp.index') }}" :active="request()->routeIs('admin.ahp.index')" class="text-white">
                            Matrix AHP
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.topsis.index') }}" :active="request()->routeIs('admin.topsis.index')" class="text-white">
                            TOPSIS
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.ahp.result') }}" :active="request()->routeIs('admin.ahp.result')" class="text-white">
                            Hasil AHP
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.topsis.result') }}" :active="request()->routeIs('admin.topsis.result')" class="text-white text-yellow-300 font-bold">
                            Hasil TOPSIS
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.topsis.ranking') }}" :active="request()->is('admin.topsis.ranking')" class="text-white">
                            Monitoring
                        </x-nav-link>
                        <x-nav-link href="{{ route('admin.topsis.riwayat') }}" :active="request()->routeIs('admin.topsis.riwayat')" class="text-white">
                            Riwayat
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="flex items-center">
                <!-- Settings Dropdown -->
                <div class="flex items-center space-x-4">
                    <span class="text-indigo-100 text-xs hidden md:block">Login as: {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-full text-sm font-bold transition shadow-md">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>