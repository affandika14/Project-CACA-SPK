<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <!-- Header -->
            <div class="bg-indigo-600 p-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-indigo-100 text-xs uppercase tracking-widest font-bold mb-1">Hasil Rekomendasi Untuk</p>
                        <h2 class="text-3xl font-extrabold">{{ $usaha->nama_usaha }}</h2>
                    </div>
                    <a href="{{ route('user.history.index') }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl text-sm transition backdrop-blur-md">
                        ← Kembali
                    </a>
                </div>
                <div class="mt-8 flex justify-center">
    <!-- Mengirim ID Usaha ke Route -->
    <a href="{{ route('user.result.download', $usaha->id) }}" 
       class="inline-flex items-center px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-2xl transition shadow-lg shadow-red-100">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Cetak Laporan PDF
    </a>
</div>
            </div>

            <div class="p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left border-b-2 border-gray-100">
                                <th class="pb-4 font-bold text-gray-600 px-4">Peringkat</th>
                                <th class="pb-4 font-bold text-gray-600 px-4">Platform Marketing</th>
                                <th class="pb-4 font-bold text-gray-600 px-4">Skor Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($rankings as $rank)
                            <tr class="{{ $rank->peringkat == 1 ? 'bg-emerald-50/50' : '' }} transition hover:bg-gray-50">
                                <td class="py-5 px-4">
                                    @if($rank->peringkat == 1)
                                        <span class="flex items-center justify-center w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full font-bold">1</span>
                                    @else
                                        <span class="flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-600 rounded-full font-bold">{{ $rank->peringkat }}</span>
                                    @endif
                                </td>
                                <td class="py-5 px-4 text-gray-800 font-medium">
                                    {{ $rank->alternatif->nama_alternatif }}
                                    @if($rank->peringkat == 1)
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Rekomendasi Terbaik
                                        </span>
                                    @endif
                                </td>
                                <td class="py-5 px-4 font-mono text-indigo-600 font-bold">
                                    {{ number_format($rank->nilai_preferensi, 4) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>