<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 py-8">
        
        <!-- Navigation & Header -->
        <div class="mb-8">
            <a href="{{ route('admin.history.index') }}" class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800 transition mb-4">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Daftar Riwayat
            </a>
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center">
                    <div class="p-3 bg-amber-100 rounded-2xl mr-4 shadow-sm">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Detail Ranking Sesi #{{ $sesi->id }}</h3>
                        <p class="text-gray-500 text-sm font-medium">Dieksekusi pada: {{ \Carbon\Carbon::parse($sesi->created_at)->format('d F Y, H:i') }} WIB</p>
                    </div>
                </div>
                <a href="{{ route('admin.history.download', $sesi->id) }}" class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition shadow-lg shadow-red-100">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
        Cetak Laporan PDF
    </a>
            </div>
        </div>

        <!-- Ranking Table Card -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <div class="p-6 bg-gray-50/50 border-b border-gray-100">
                <h4 class="font-bold text-gray-700 flex items-center italic">
                    <span class="mr-2">📝</span> Keterangan: {{ $sesi->keterangan ?? '-' }}
                </h4>
            </div>
            
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 border-b border-gray-100">
                    <tr class="text-center">
                        <th class="px-6 py-4 font-bold w-32">Rank</th>
                        <th class="px-6 py-4 font-bold text-left">Platform Alternatif</th>
                        <th class="px-6 py-4 font-bold w-64 rounded-tr-3xl">Skor Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($results as $item)
                    <tr class="transition-colors {{ $item->peringkat == 1 ? 'bg-amber-50/50' : 'hover:bg-gray-50' }}">
                        <td class="px-6 py-6 text-center">
                            @if($item->peringkat == 1)
                                <span class="inline-flex items-center px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full font-black text-xs ring-1 ring-amber-200 shadow-sm">
                                    🏆 JUARA 1
                                </span>
                            @else
                                <span class="font-black text-gray-300 text-xl tracking-tighter">#{{ $item->peringkat }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-6">
                            <div class="text-lg font-extrabold text-gray-800 tracking-tight uppercase">
                                {{ $item->alternatif->nama_alternatif }}
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="font-mono font-black text-indigo-600 bg-indigo-50 px-4 py-2 rounded-xl text-lg border border-indigo-100">
                                {{ number_format($item->nilai_preferensi, 6) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-400 font-medium italic">* Data ini adalah arsip permanen dan tidak dapat diubah untuk menjaga integritas hasil perhitungan.</p>
        </div>
    </div>
</x-app-layout>