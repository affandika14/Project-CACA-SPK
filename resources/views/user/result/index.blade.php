<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Hasil Rekomendasi Platform
            </h2>
            <p class="mt-2 text-lg text-gray-600">
                Berdasarkan perhitungan gabungan metode AHP dan TOPSIS
            </p>
        </div>

        <div class="flex flex-col gap-6">
            <!-- Table Card -->
            <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                        <h5 class="text-xl font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Tabel Perankingan
                        </h5>
                        <form action="{{ route('user.result.download_temp') }}" method="POST" class="print:hidden">
    @csrf
    {{-- Kita kirim data results dalam bentuk JSON agar persis dengan yang tampil di tabel --}}
    <input type="hidden" name="pdf_data" value="{{ json_encode($results) }}">
    
    <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-red-100">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Cetak Laporan (PDF)
    </button>
</form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-white uppercase bg-gray-800">
                                <tr class="text-center">
                                    <th scope="col" class="px-6 py-4 rounded-tl-xl">Peringkat</th>
                                    <th scope="col" class="px-6 py-4 text-left">Nama Platform</th>
                                    <th scope="col" class="px-6 py-4">Nilai Preferensi (V)</th>
                                    <th scope="col" class="px-6 py-4 rounded-tr-xl">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($results as $res)
                                <tr class="bg-white hover:bg-indigo-50/50 transition-colors text-center">
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        @if($res->peringkat == 1)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-black ring-1 ring-amber-200">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                1
                                            </span>
                                        @else
                                            <span class="text-gray-600">{{ $res->peringkat }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-extrabold text-gray-800 text-left">
                                        {{ $res->alternatif->nama_alternatif }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-indigo-600 font-semibold">
                                        {{ number_format($res->nilai_preferensi, 4) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($res->peringkat <= 3)
                                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wider">
                                                Sangat Direkomendasikan
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-medium uppercase tracking-wider">
                                                Dipertimbangkan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">
                                        Belum ada data hasil. Silakan lakukan proses penilaian AHP terlebih dahulu.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Analysis Note -->
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-6 rounded-r-2xl shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wider">Catatan Analisis:</h3>
                        <div class="mt-1 text-sm text-indigo-700 leading-relaxed">
                            Platform dengan <span class="font-bold">Nilai Preferensi (V)</span> mendekati <span class="font-bold">1.0000</span> adalah platform yang paling mendekati solusi ideal positif dan paling menjauhi solusi ideal negatif.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>