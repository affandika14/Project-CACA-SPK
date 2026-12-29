<!-- ranking final -->
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-2xl mr-4">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Ranking Platform Marketing</h3>
            </div>
            <div class="flex gap-3 print:hidden">
                <a href="{{ route('admin.topsis.result') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition shadow-sm text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Lihat Detail Tabel
                </a>
                <form action="{{ route('admin.history.preview_pdf') }}" method="POST" target="_blank">
        @csrf
        <input type="hidden" name="results" value="{{ json_encode($results) }}">
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-xl font-semibold text-white hover:bg-red-700 transition shadow-lg shadow-red-100 text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            Cetak Laporan (PDF)
        </button>
    </form>
            </div>
        </div>

        <!-- Hero Recommendation Card -->
        <div class="bg-emerald-50 border-2 border-emerald-100 rounded-3xl p-6 md:p-8 mb-10 flex items-center shadow-sm relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 text-emerald-100 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            </div>
            <div class="relative z-10 flex items-center flex-col md:flex-row text-center md:text-left">
                <div class="bg-emerald-500 p-4 rounded-2xl text-white mb-4 md:mb-0 md:mr-6 shadow-lg shadow-emerald-200">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"></path></svg>
                </div>
                <div>
                    <h5 class="text-xl font-black text-emerald-900 mb-1 tracking-tight">Rekomendasi Utama:</h5>
                    <p class="text-emerald-800 leading-relaxed max-w-2xl">Berdasarkan metode TOPSIS, platform <span class="font-black underline decoration-emerald-300 decoration-4 underline-offset-4">{{ $results[0]['nama'] }}</span> terpilih sebagai strategi pemasaran terbaik dengan nilai preferensi tertinggi yaitu <span class="font-mono font-bold">{{ number_format($results[0]['v'], 4) }}</span>.</p>
                </div>
            </div>
        </div>

        <!-- Ranking Table Card -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
            <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                <h6 class="font-black text-gray-400 uppercase tracking-widest text-xs">Tabel Hasil Akhir (Preferensi)</h6>
                <form action="{{ route('admin.topsis.save') }}" method="POST" class="print:hidden">
                    @csrf
                    <input type="hidden" name="results" value="{{ json_encode($results) }}">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition shadow-md shadow-emerald-100">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan ke Riwayat
                    </button>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 border-b border-gray-100">
                        <tr class="text-center">
                            <th class="px-6 py-4 font-bold w-32">Ranking</th>
                            <th class="px-6 py-4 font-bold text-left">Platform Alternatif</th>
                            <th class="px-6 py-4 font-bold w-64">Nilai Preferensi (V)</th>
                            <th class="px-6 py-4 font-bold w-48 rounded-tr-3xl">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($results as $index => $res)
                        <tr class="transition-colors {{ $index == 0 ? 'bg-emerald-50/30' : 'hover:bg-gray-50' }}">
                            <td class="px-6 py-6 text-center">
                                @if($index == 0)
                                    <span class="inline-flex items-center px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full font-black text-xs ring-1 ring-amber-200 shadow-sm">
                                        <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        JUARA 1
                                    </span>
                                @else
                                    <span class="font-black text-gray-300 text-xl tracking-tighter">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-6">
                                <div class="font-extrabold text-gray-800 text-lg tracking-tight uppercase">{{ $res['nama'] }}</div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="w-full bg-gray-100 rounded-full h-2.5 mb-2 overflow-hidden shadow-inner">
                                    <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $res['v'] * 100 }}%"></div>
                                </div>
                                <div class="flex justify-between items-center px-0.5">
                                    <span class="font-mono font-black text-indigo-600">{{ number_format($res['v'], 4) }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Preference V</span>
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center">
                                @if($index == 0)
                                    <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest ring-1 ring-emerald-200">
                                        Sangat Direkomendasikan
                                    </span>
                                @elseif($index < 3)
                                    <span class="px-3 py-1.5 rounded-xl bg-sky-100 text-sky-700 text-[10px] font-black uppercase tracking-widest ring-1 ring-sky-200">
                                        Direkomendasikan
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 rounded-xl bg-gray-50 text-gray-400 text-[10px] font-black uppercase tracking-widest ring-1 ring-gray-200">
                                        Dipertimbangkan
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>