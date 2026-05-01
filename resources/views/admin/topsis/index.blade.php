<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Input Penilaian Alternatif</h2>
                <p class="text-gray-600 text-sm italic">Penentuan skor berdasarkan sub-kriteria untuk perhitungan TOPSIS.</p>
            </div>
            <button type="submit" form="formPenilaian" 
                class="inline-flex items-center px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-xl transition shadow-lg shadow-indigo-200 active:scale-95 group">
                <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                </svg>
                Simpan Penilaian
            </button>

            <a href="{{ route('admin.topsis.calculate') }}" 
            class="inline-flex items-center px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-xl transition shadow-lg shadow-indigo-200 active:scale-95 group">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Hitung TOPSIS
        </a>
        </div>

        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <div class="p-8">
                <!-- Info Alert -->
                <div class="flex p-5 mb-8 text-sm text-blue-800 rounded-2xl bg-blue-50 border border-blue-100 items-start shadow-sm">
                    <svg class="flex-shrink-0 inline w-5 h-5 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <span class="font-bold">Info Perhitungan:</span> Pilih sub-kriteria yang paling sesuai untuk setiap platform. Skor (1-4) akan diambil secara otomatis dari bobot sub-kriteria yang telah Anda definisikan sebelumnya di menu Kriteria.
                    </div>
                </div>

                <form action="{{ route('admin.topsis.store') }}" method="POST" id="formPenilaian">
                    @csrf
                    <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="text-xs text-white uppercase bg-gray-800">
                                <tr class="text-center">
                                    <th class="px-6 py-5 font-bold text-left sticky left-0 bg-gray-800 z-20 border-r border-gray-700 min-w-[200px]">
                                        Alternatif / Platform
                                    </th>
                                    @foreach($kriterias as $k)
                                        <th class="px-6 py-5 font-bold tracking-wider min-w-[250px]">
                                            {{ $k->nama_kriteria }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($alternatifs as $alt)
                                <tr class="hover:bg-indigo-50/40 transition-colors">
                                    <td class="px-6 py-5 font-black text-indigo-700 sticky left-0 bg-white z-10 border-r border-gray-100 shadow-[2px_0_5px_rgba(0,0,0,0.03)] uppercase tracking-tight">
                                        {{ $alt->nama_alternatif }}
                                    </td>
                                    @foreach($kriterias as $k)
                                        <td class="px-6 py-5">
                                            @php
                                                $selected = $penilaians[$alt->id_alternatif][$k->id_kriteria]->id_sub_kriteria ?? '';
                                            @endphp
                                            <select name="skor[{{ $alt->id_alternatif }}][{{ $k->id_kriteria }}]" 
                                                class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-all outline-none" 
                                                required>
                                                <option value="" class="text-gray-400 italic">-- Pilih Sub-Kriteria --</option>
                                                @foreach($k->subKriterias as $sub)
                                                    <option value="{{ $sub->id_subkriteria }}" {{ $selected == $sub->id_subkriteria ? 'selected' : '' }}>
                                                        {{ $sub->nama_subkriteria }} (Skor: {{ $sub->bobot_subkriteria }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>