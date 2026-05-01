<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- Main Report Card -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100 print:shadow-none print:border-none">
            
            <!-- Header Section -->
            <div class="bg-slate-900 py-10 px-8 text-center text-white print:bg-white print:text-slate-900 print:border-b-2 print:border-slate-200">
                <div class="flex justify-center mb-4 print:hidden">
                    <div class="p-3 bg-slate-800 rounded-2xl">
                        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-widest mb-1">Laporan Hasil Rekomendasi Platform</h2>
                <h3 class="text-lg font-medium text-slate-400 print:text-slate-600 italic">Studi Kasus: Mealbycafi</h3>
                <div class="mt-6 flex justify-center items-center space-x-2 text-sm text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Tanggal Cetak: {{ $date }}</span>
                </div>
            </div>

            <!-- Table Section -->
            <div class="p-8">
                <div class="overflow-hidden border border-slate-100 rounded-2xl shadow-sm">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-700 uppercase text-xs font-bold border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-center w-24">Peringkat</th>
                                <th class="px-6 py-4 text-left">Nama Platform</th>
                                <th class="px-6 py-4 text-right">Nilai Preferensi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($results as $res)
                            <tr class="hover:bg-slate-50/50 transition-colors {{ $loop->first ? 'bg-indigo-50/30' : '' }}">
                                <td class="px-6 py-5 text-center font-black">
                                    @if($res->peringkat == 1)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-400 text-white shadow-sm">1</span>
                                    @elseif($res->peringkat == 2)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-300 text-white shadow-sm">2</span>
                                    @elseif($res->peringkat == 3)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-600/60 text-white shadow-sm">3</span>
                                    @else
                                        <span class="text-slate-400">{{ $res->peringkat }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    <div class="font-bold text-slate-800 uppercase tracking-tight">
                                        {{ $res->alternatif->nama_alternatif }}
                                    </div>
                                    @if($loop->first)
                                        <span class="text-[10px] bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-bold uppercase tracking-widest">Rekomendasi Utama</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right font-mono font-bold text-slate-600">
                                    {{ number_format($res->nilai_preferensi, 4) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Info -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <h4 class="text-[10px] font-bold uppercase text-slate-400 tracking-widest mb-1">Metode Analisis</h4>
                        <p class="text-sm font-bold text-slate-700 leading-tight">Integrasi AHP (Analytic Hierarchy Process) & TOPSIS</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <h4 class="text-[10px] font-bold uppercase text-slate-400 tracking-widest mb-1">Status Laporan</h4>
                        <p class="text-sm font-bold text-emerald-600 leading-tight">Terverifikasi Sistem Otomatis</p>
                    </div>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="bg-slate-50 p-8 border-t border-slate-100">
                <div class="flex flex-col md:flex-row justify-between items-center text-xs text-slate-400 gap-4">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.9L10 9.503l7.834-4.603a1 1 0 00-1.035-1.507A4.453 4.453 0 0013 3a4.453 4.453 0 00-3.834 2.803L10 6.603l-.834-.8a4.453 4.453 0 00-3.834-2.803c-.396 0-.782.051-1.15.147a1 1 0 00-1.015 1.753z" clip-rule="evenodd"></path></svg>
                        Dicetak secara otomatis oleh Sistem SPK Marketing
                    </div>
                    <div class="font-medium">
                        &copy; 2026 Mealbycafi SPK System. Seluruh hak cipta dilindungi.
                    </div>
                </div>
            </div>
        </div>

        <!-- Print Action Button (Hidden during Print) -->
        <div class="mt-8 flex justify-center print:hidden">
            <button onclick="window.print()" class="px-8 py-3 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition shadow-lg active:scale-95 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </div>
    </div>
</x-app-layout>