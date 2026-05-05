<!-- hasil topsis -->
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-2xl mr-4 shadow-sm">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight text-indigo-900">Hasil Perhitungan TOPSIS</h3>
            </div>
            <a href="{{ route('admin.topsis.index') }}" 
               class="inline-flex items-center px-6 py-2.5 bg-white border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-bold rounded-xl transition-all shadow-sm group">
                <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Penilaian
            </a>
            <div class="flex justify-end mb-4">
    <a href="{{ route('admin.topsis.export_excel') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-emerald-700 transition flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        Download Laporan Excel
    </a>
</div>
        </div>

        <!-- Main Preference Table -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100 mb-12">
            <div class="bg-indigo-600 py-4 px-8">
                <h4 class="text-white font-black uppercase tracking-widest text-sm">Tabel 3.12: Nilai Preferensi & Ranking</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center">
                    <thead class="bg-gray-800 text-white uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 w-24">Rank</th>
                            <th class="px-6 py-4 text-left">Alternatif Platform</th>
                            <th class="px-6 py-4">Nilai Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 uppercase tracking-tight">
                        @foreach($results as $index => $res)
                        <tr class="{{ $index == 0 ? 'bg-emerald-50 font-black' : 'hover:bg-gray-50' }} transition-colors">
                            <td class="px-6 py-4 font-mono {{ $index == 0 ? 'text-emerald-600 text-lg' : 'text-gray-400' }}">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 text-left font-bold text-gray-800">
                                {{ $res['nama'] }}
                            </td>
                            <td class="px-6 py-4 font-mono text-indigo-600">
                                {{ number_format($res['v'], 4) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="relative flex py-5 items-center mb-10">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="flex-shrink mx-4 text-gray-400 text-xs font-black uppercase tracking-[0.3em]">Detail Proses Perhitungan (Bab 3)</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <!-- Matrix Tables Container -->
        <div class="space-y-10">
            
            {{-- Tabel 3.6: Matriks Keputusan (X) --}}
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                <div class="bg-gray-700 py-3 px-6"><span class="text-white text-xs font-bold uppercase tracking-widest">Tabel 3.6: Matriks Keputusan (X)</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase">
                            <tr>
                                <th class="px-4 py-3 text-left sticky left-0 bg-gray-50 border-r border-gray-100 min-w-[150px]">Alternatif</th>
                                @foreach($kriterias as $k) <th class="px-4 py-3">{{ $k->nama_kriteria }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 uppercase tracking-tighter">
                            @foreach($alternatifs as $alt)
                            <tr class="hover:bg-indigo-50/30 transition-colors">
                                <td class="px-4 py-3 text-left font-bold bg-white sticky left-0 border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.02)]">{{ $alt->nama_alternatif }}</td>
                                @foreach($kriterias as $k) <td class="px-4 py-3">{{ $matrix[$alt->id_alternatif][$k->id_kriteria] }}</td> @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabel 3.7: Matriks Ternormalisasi (R) --}}
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                <div class="bg-gray-700 py-3 px-6"><span class="text-white text-xs font-bold uppercase tracking-widest text-center">Tabel 3.7: Matriks Ternormalisasi (R)</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase">
                            <tr>
                                <th class="px-4 py-3 text-left sticky left-0 bg-gray-50 border-r border-gray-100 min-w-[150px]">Alternatif</th>
                                @foreach($kriterias as $k) <th class="px-4 py-3">{{ $k->nama_kriteria }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($alternatifs as $alt)
                            <tr class="hover:bg-indigo-50/30 transition-colors">
                                <td class="px-4 py-3 text-left font-bold bg-white sticky left-0 border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.02)] uppercase tracking-tighter">{{ $alt->nama_alternatif }}</td>
                                @foreach($kriterias as $k) <td class="px-4 py-3 font-mono">{{ number_format($normalized[$alt->id_alternatif][$k->id_kriteria], 4) }}</td> @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabel 3.8: Matriks Ternormalisasi Terbobot (Y) --}}
            <div class="bg-white shadow-md rounded-2xl border-2 border-indigo-100 overflow-hidden">
                <div class="bg-indigo-600 py-3 px-6"><span class="text-white text-xs font-bold uppercase tracking-widest">Tabel 3.8: Matriks Ternormalisasi Terbobot (Y)</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead class="bg-indigo-50 border-b border-indigo-100 text-indigo-900 uppercase">
                            <tr>
                                <th class="px-4 py-3 text-left sticky left-0 bg-indigo-50 border-r border-indigo-100 min-w-[150px]">Alternatif</th>
                                @foreach($kriterias as $k) <th class="px-4 py-3 tracking-tighter">{{ $k->nama_kriteria }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-indigo-50 uppercase tracking-tighter">
                            @foreach($alternatifs as $alt)
                            <tr class="hover:bg-indigo-50/50 transition-colors">
                                <td class="px-4 py-3 text-left font-bold bg-white sticky left-0 border-r border-indigo-100 shadow-[2px_0_5px_rgba(0,0,0,0.02)]">{{ $alt->nama_alternatif }}</td>
                                @foreach($kriterias as $k) <td class="px-4 py-3 font-mono font-bold text-indigo-600">{{ number_format($weighted[$alt->id_alternatif][$k->id_kriteria], 4) }}</td> @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabel 3.9: Solusi Ideal --}}
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                <div class="bg-sky-600 py-3 px-6 text-center"><span class="text-white text-xs font-bold uppercase tracking-widest">Tabel 3.9: Solusi Ideal Positif (A+) & Negatif (A-)</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase">
                            <tr>
                                <th class="px-4 py-3 text-left border-r border-gray-100 w-48">Solusi</th>
                                @foreach($kriterias as $k) <th class="px-4 py-3">{{ $k->nama_kriteria }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 uppercase tracking-tighter">
                            <tr class="bg-emerald-50 font-bold text-emerald-700">
                                <td class="px-4 py-4 text-left border-r border-emerald-100">Ideal Positif (A+)</td>
                                @foreach($kriterias as $k) <td class="px-4 py-4 font-mono">{{ number_format($idealPositif[$k->id_kriteria], 4) }}</td> @endforeach
                            </tr>
                            <tr class="bg-rose-50 font-bold text-rose-700">
                                <td class="px-4 py-4 text-left border-r border-rose-100">Ideal Negatif (A-)</td>
                                @foreach($kriterias as $k) <td class="px-4 py-4 font-mono">{{ number_format($idealNegatif[$k->id_kriteria], 4) }}</td> @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Jarak Solusi Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Tabel 3.10: Jarak Positif --}}
                <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="bg-amber-500 py-3 px-6 text-center"><span class="text-white text-xs font-bold uppercase tracking-widest">Tabel 3.10: Jarak Positif (D+)</span></div>
                    <table class="w-full text-xs text-center border-collapse">
                        <tbody class="divide-y divide-gray-50 uppercase tracking-tighter">
                            @foreach($alternatifs as $alt)
                            <tr class="hover:bg-amber-50/50 transition-colors">
                                <td class="px-6 py-3 text-left font-bold text-gray-500 border-r border-gray-100">{{ $alt->nama_alternatif }}</td>
                                <td class="px-6 py-3 font-mono font-black text-amber-600">{{ number_format($dPlus[$alt->id_alternatif], 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tabel 3.11: Jarak Negatif --}}
                <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="bg-rose-500 py-3 px-6 text-center"><span class="text-white text-xs font-bold uppercase tracking-widest">Tabel 3.11: Jarak Negatif (D-)</span></div>
                    <table class="w-full text-xs text-center border-collapse text-center">
                        <tbody class="divide-y divide-gray-50 uppercase tracking-tighter">
                            @foreach($alternatifs as $alt)
                            <tr class="hover:bg-rose-50/50 transition-colors">
                                <td class="px-6 py-3 text-left font-bold text-gray-500 border-r border-gray-100 text-center">{{ $alt->nama_alternatif }}</td>
                                <td class="px-6 py-3 font-mono font-black text-rose-600 text-center">{{ number_format($dMinus[$alt->id_alternatif], 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>