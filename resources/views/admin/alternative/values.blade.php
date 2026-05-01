<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Matriks Keputusan</h2>
            <p class="text-gray-600">Input nilai rating performa setiap alternatif berdasarkan kriteria yang ada.</p>
        </div>

        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <!-- Card Header -->
            <div class="bg-gray-800 py-5 px-8">
                <h5 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Rating Alternatif
                </h5>
            </div>

            <div class="p-8">
                <form action="{{ route('alternative.store_values') }}" method="POST">
                    @csrf
                    
                    <div class="overflow-x-auto rounded-2xl border border-gray-100">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                                <tr class="text-center">
                                    <th class="px-6 py-4 font-bold text-left sticky left-0 bg-gray-50 z-10 border-r border-gray-200">
                                        Alternatif / Platform
                                    </th>
                                    @foreach($kriterias as $k)
                                        <th class="px-6 py-4 font-bold min-w-[120px]">
                                            {{ $k->nama_kriteria }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($alternatifs as $a)
                                <tr class="hover:bg-indigo-50/30 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-800 sticky left-0 bg-white z-10 border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                        {{ $a->nama_alternatif }}
                                    </td>
                                    @foreach($kriterias as $k)
                                        <td class="px-6 py-4 text-center">
                                            @php 
                                                $currentVal = $perhitungans[$a->id_alternatif]->where('id_kriteria', $k->id_kriteria)->first()->nilai ?? 1;
                                            @endphp
                                            <input type="number" 
                                                name="nilai[{{ $a->id_alternatif }}][{{ $k->id_kriteria }}]" 
                                                class="w-20 text-center border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all py-2" 
                                                min="1" max="5" value="{{ $currentVal }}" required>
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Action Footer -->
                    <div class="flex justify-between items-center mt-10">
                        <div class="flex items-center text-amber-600 bg-amber-50 px-4 py-2 rounded-xl text-xs font-semibold">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            Skala Penilaian: 1 (Sangat Rendah) - 5 (Sangat Tinggi)
                        </div>
                        
                        <button type="submit" 
                            class="inline-flex items-center px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-xl transition-all shadow-lg shadow-indigo-200 active:scale-95 group">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Simpan Matriks Keputusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>