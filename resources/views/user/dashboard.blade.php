<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="bg-indigo-700 rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="p-8 sm:p-12 flex flex-col md:flex-row justify-between items-center text-white">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl font-extrabold mb-2">Selamat Datang di Portal User</h2>
                    <p class="text-indigo-100 text-lg opacity-90">Sistem Pendukung Keputusan Pemilihan Platform Digital Marketing.</p>
                </div>
                <div class="hidden md:block opacity-20">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Card Mulai Analisis -->
            <div class="bg-white rounded-2xl shadow-sm border-t-4 border-cyan-500 p-8 flex flex-col items-center text-center transition hover:-translate-y-2">
                <div class="w-20 h-20 bg-cyan-50 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-3">Mulai Analisis Baru</h4>
                <p class="text-gray-500 mb-8">Input profil bisnis dan tentukan prioritas kriteria untuk rekomendasi terbaik.</p>
                
                <div class="w-full space-y-3">
                    <a href="{{ route('user.kuesioner.index') }}" class="block w-full bg-cyan-500 hover:bg-cyan-600 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-cyan-200">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('user.result.index') }}" class="block w-full border-2 border-cyan-500 text-cyan-600 font-bold py-3 rounded-xl hover:bg-cyan-50 transition">
                        Lihat Hasil
                    </a>
                </div>
            </div>

            <!-- Card Riwayat -->
            <div class="bg-white rounded-2xl shadow-sm border-t-4 border-amber-500 p-8 flex flex-col items-center text-center transition hover:-translate-y-2">
                <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-3">Riwayat & Panduan</h4>
                <p class="text-gray-500 mb-8">Lihat kembali hasil analisis sebelumnya atau pelajari cara kerja perhitungan.</p>
                
                <div class="w-full mt-auto">
                    <button class="w-full bg-gray-100 text-gray-400 font-bold py-3 rounded-xl cursor-not-allowed flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        Segera Hadir
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>