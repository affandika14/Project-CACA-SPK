<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Admin</h2>
            <p class="mt-2 text-lg text-gray-600">
                Selamat datang di Sistem Pendukung Keputusan Pemilihan Platform Digital Marketing Mealbycafi.
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Total Kriteria -->
            <div class="bg-indigo-600 rounded-2xl shadow-xl shadow-indigo-100 overflow-hidden transition-transform hover:-translate-y-1">
                <div class="p-6 text-center">
                    <h6 class="text-indigo-100 text-xs font-bold uppercase tracking-widest mb-1">Total Kriteria</h6>
                    <h2 class="text-5xl font-black text-white mb-3">{{ $totalCriteria }}</h2>
                    <a href="{{ route('criteria.index') }}" class="text-indigo-200 text-sm font-semibold hover:text-white transition-colors flex items-center justify-center">
                        Kelola Kriteria <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Total Alternatif -->
            <div class="bg-emerald-600 rounded-2xl shadow-xl shadow-emerald-100 overflow-hidden transition-transform hover:-translate-y-1">
                <div class="p-6 text-center">
                    <h6 class="text-emerald-100 text-xs font-bold uppercase tracking-widest mb-1">Total Alternatif</h6>
                    <h2 class="text-5xl font-black text-white mb-3">{{ $totalAlternative }}</h2>
                    <a href="{{ route('alternative.index') }}" class="text-emerald-200 text-sm font-semibold hover:text-white transition-colors flex items-center justify-center">
                        Kelola Alternatif <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Status AHP -->
            <div class="rounded-2xl shadow-xl overflow-hidden transition-transform hover:-translate-y-1 {{ $isAhpCalculated ? 'bg-cyan-600 shadow-cyan-100' : 'bg-slate-500 shadow-slate-100' }}">
                <div class="p-6 text-center text-white">
                    <h6 class="text-white/70 text-xs font-bold uppercase tracking-widest mb-1">Status Bobot AHP</h6>
                    <h4 class="text-xl font-bold mt-2">{{ $isAhpCalculated ? 'Sudah Terhitung' : 'Belum Terhitung' }}</h4>
                    <p class="text-white/60 text-xs mt-2 italic">Matriks Perbandingan Berpasangan</p>
                </div>
            </div>

            <!-- Status Topsis -->
            <div class="rounded-2xl shadow-xl overflow-hidden transition-transform hover:-translate-y-1 {{ $isTopsisReady ? 'bg-amber-500 shadow-amber-100' : 'bg-rose-600 shadow-rose-100' }}">
                <div class="p-6 text-center text-white">
                    <h6 class="text-white/70 text-xs font-bold uppercase tracking-widest mb-1">Status Perankingan</h6>
                    <h4 class="text-xl font-bold mt-2">{{ $isTopsisReady ? 'Siap Diproses' : 'Data Belum Lengkap' }}</h4>
                    <p class="text-white/60 text-xs mt-2 italic">Kesiapan Matriks Keputusan</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Alur Sistem -->
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-800">Alur Penggunaan Sistem</h3>
                </div>
                <div class="p-0">
                    <div class="divide-y divide-gray-100">
                        <!-- Step 1 -->
                        <div class="px-8 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="text-gray-700 font-medium">1. Input Data Master Kriteria</span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full uppercase tracking-tighter">Selesai</span>
                        </div>
                        
                        <!-- Step 2 -->
                        <div class="px-8 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="text-gray-700 font-medium">2. Lakukan Perbandingan Berpasangan (AHP)</span>
                            @if($isAhpCalculated) 
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full uppercase tracking-tighter">Selesai</span> 
                            @else 
                                <a href="{{ route('admin.ahp.index') }}" class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full uppercase tracking-tighter hover:bg-amber-200 transition-colors">Perlu Tindakan</a> 
                            @endif
                        </div>

                        <!-- Step 3 -->
                        <div class="px-8 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="text-gray-700 font-medium">3. Input Nilai Rating Alternatif</span>
                            @if($isTopsisReady) 
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full uppercase tracking-tighter">Selesai</span> 
                            @else 
                                <span class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-full uppercase tracking-tighter">Belum Lengkap</span> 
                            @endif
                        </div>

                        <!-- Step 4 -->
                        <div class="px-8 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="text-gray-700 font-medium">4. Lihat Hasil Ranking (TOPSIS)</span>
                            <a href="{{ route('admin.topsis.index') }}" class="inline-flex items-center text-indigo-600 font-bold text-sm hover:text-indigo-800 transition-colors">
                                Proses Sekarang <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Case Study -->
            <div class="bg-indigo-50 rounded-3xl p-8 border border-indigo-100 relative overflow-hidden group">
                <div class="absolute -right-8 -top-8 text-indigo-100 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path></svg>
                </div>
                <div class="relative z-10">
                    <h5 class="text-indigo-900 font-black text-xl mb-6">Informasi Studi Kasus</h5>
                    <div class="space-y-4">
                        <div>
                            <p class="text-indigo-400 text-xs font-bold uppercase tracking-widest">Nama UMKM</p>
                            <p class="text-indigo-900 font-bold text-lg">Mealbycafi</p>
                        </div>
                        <div>
                            <p class="text-indigo-400 text-xs font-bold uppercase tracking-widest">Metode</p>
                            <p class="text-indigo-900 font-semibold">AHP (Bobot) & TOPSIS (Ranking)</p>
                        </div>
                        <div class="pt-4 border-t border-indigo-100">
                            <p class="text-indigo-700 text-sm leading-relaxed italic">
                                "Sistem ini dirancang untuk merekomendasikan platform digital marketing berdasarkan biaya, jangkauan, dan efektivitas konten."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>