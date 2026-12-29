<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Tombol Cetak Excel -->
<a href="{{ route('admin.ahp.export_excel') }}" class="inline-block bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-emerald-700 transition">
    Export ke Excel
</a>
        
        <!-- 1. Matriks Perbandingan Berpasangan -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100 mb-8">
            <div class="bg-indigo-600 py-4 px-6">
                <h5 class="text-white font-bold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                    1. Matriks Perbandingan Berpasangan (Kriteria Utama)
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center border-collapse">
                    <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left sticky left-0 bg-gray-50 border-r border-gray-100 min-w-[160px]">Kriteria</th>
                            @foreach($kriterias as $k) 
                                <th class="px-6 py-4 font-bold min-w-[120px]">{{ $k->nama_kriteria }}</th> 
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kriterias as $kRow)
                        <tr class="hover:bg-indigo-50/30 transition-colors">
                            <th class="px-6 py-4 text-left font-bold text-gray-900 sticky left-0 bg-white border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.02)] uppercase tracking-tighter">
                                {{ $kRow->nama_kriteria }}
                            </th>
                            @foreach($kriterias as $kCol)
                                <td class="px-6 py-4 font-mono text-gray-600">
                                    {{ number_format($matrix[$kRow->id_kriteria][$kCol->id_kriteria], 3) }}
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-indigo-50/50 font-black text-indigo-900 border-t-2 border-indigo-100">
                        <tr>
                            <td class="px-6 py-4 text-left sticky left-0 bg-indigo-50 border-r border-indigo-100 uppercase text-xs">Jumlah (Total Kolom)</td>
                            @foreach($kriterias as $k) 
                                <td class="px-6 py-4 font-mono">{{ number_format($colSum[$k->id_kriteria], 3) }}</td> 
                            @endforeach
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- 2. Matriks Normalisasi & Prioritas -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100 mb-8">
            <div class="bg-emerald-600 py-4 px-6">
                <h5 class="text-white font-bold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    2. Matriks Normalisasi & Prioritas (Bobot Akhir)
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center border-collapse">
                    <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left sticky left-0 bg-gray-50 border-r border-gray-100 min-w-[160px]">Kriteria</th>
                            @foreach($kriterias as $k) 
                                <th class="px-6 py-4 font-bold min-w-[120px]">{{ $k->nama_kriteria }}</th> 
                            @endforeach
                            <th class="px-6 py-4 bg-amber-50 text-amber-800 font-black border-l-2 border-amber-100">Bobot (Rata-rata)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kriterias as $kRow)
                        <tr class="hover:bg-emerald-50/30 transition-colors">
                            <th class="px-6 py-4 text-left font-bold text-gray-900 sticky left-0 bg-white border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.02)] uppercase tracking-tighter">
                                {{ $kRow->nama_kriteria }}
                            </th>
                            @foreach($kriterias as $kCol)
                                <td class="px-6 py-4 font-mono text-gray-500">
                                    {{ number_format($matrix[$kRow->id_kriteria][$kCol->id_kriteria] / $colSum[$kCol->id_kriteria], 3) }}
                                </td>
                            @endforeach
                            <td class="px-6 py-4 font-mono font-black text-emerald-600 bg-emerald-50/30 border-l-2 border-emerald-100">
                                {{ number_format($kRow->bobot, 4) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detail Validasi Konsistensi -->
        <div class="bg-sky-50 border-2 border-sky-100 rounded-3xl p-6 shadow-sm">
            <h6 class="text-sky-900 font-black flex items-center mb-4 uppercase tracking-widest text-xs">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                Detail Validasi Konsistensi
            </h6>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center mb-6">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-sky-100">
                    <span class="text-[10px] font-bold text-sky-400 uppercase tracking-widest block mb-1">Consistency Index (CI)</span>
                    <p class="text-2xl font-black text-sky-800 font-mono">{{ number_format($ci, 4) }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-sky-100">
                    <span class="text-[10px] font-bold text-sky-400 uppercase tracking-widest block mb-1">Random Index (RI) n={{ $n }}</span>
                    <p class="text-2xl font-black text-sky-800 font-mono">{{ number_format($ri, 2) }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-indigo-200">
                    <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest block mb-1">Consistency Ratio (CR)</span>
                    <p class="text-2xl font-black text-indigo-600 font-mono">{{ number_format($cr, 4) }}</p>
                </div>
            </div>

            <div class="flex justify-center">
                @if($cr <= 0.1)
                    <div class="inline-flex items-center px-6 py-2 bg-emerald-500 text-white rounded-full font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-200 animate-pulse">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Status: KONSISTEN (Valid)
                    </div>
                @else
                    <div class="inline-flex items-center px-6 py-2 bg-rose-500 text-white rounded-full font-black text-xs uppercase tracking-widest shadow-lg shadow-rose-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Status: TIDAK KONSISTEN (Harap Input Ulang)
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>