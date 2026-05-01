<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ openTambah: false }">
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl shadow-sm">
                <svg class="w-5 h-5 text-emerald-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span class="text-emerald-800 font-medium"><strong>Berhasil!</strong> {{ session('success') }}</span>
            </div>
        @endif

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kriteria & Sub-Kriteria</h2>
                <p class="text-gray-500 text-sm">Kelola parameter penilaian dan bobot perhitungan AHP.</p>
            </div>
            <button @click="openTambah = true" 
                class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kriteria
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-white uppercase bg-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-center w-16">No</th>
                            <th class="px-6 py-4">Nama Kriteria / Sub-Kriteria</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4 text-center">Bobot (AHP)</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kriterias as $k)
                            {{-- Baris Kriteria Utama --}}
                            <tr class="bg-indigo-50/50">
                                <td class="px-6 py-4 text-center font-bold text-indigo-900">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-black text-indigo-900 uppercase tracking-tight">{{ $k->nama_kriteria }}</td>
                                <td class="px-6 py-4 text-indigo-700 text-xs">{{ $k->deskripsi ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-indigo-600 text-white rounded-lg font-mono font-bold">
                                        {{ number_format($k->bobot, 4) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center space-x-2" x-data="{ openEditKri{{ $k->id_kriteria }}: false }">
                                        <button @click="openEditKri{{ $k->id_kriteria }} = true" class="p-2 text-amber-600 bg-amber-50 rounded-lg hover:bg-amber-100 transition shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <form action="{{ route('criteria.destroy', $k->id_kriteria) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus kriteria utama?')" class="p-2 text-rose-600 bg-rose-50 rounded-lg hover:bg-rose-100 transition shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>

                                        @include('admin.criteria.modals.edit-kriteria')
                                    </div>
                                </td>
                            </tr>

                            {{-- Baris Sub-Kriteria --}}
                            @foreach($k->subKriterias as $sub)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td></td>
                                <td class="px-6 py-4 pl-12 text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                    {{ $sub->nama_subkriteria }}
                                </td>
                                <td class="px-6 py-4 text-gray-400 text-xs italic">Sub-kriteria dari {{ $k->nama_kriteria }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-md font-bold text-xs">
                                        {{ $sub->bobot_subkriteria }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center space-x-2" x-data="{ openEditSub{{ $sub->id_subkriteria }}: false }">
                                        <button @click="openEditSub{{ $sub->id_subkriteria }} = true" class="text-xs font-bold text-amber-600 hover:underline px-2 py-1">Edit Nilai</button>
                                        <form action="{{ route('sub_criteria.destroy', $sub->id_subkriteria) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus?')" class="text-xs font-bold text-rose-400 hover:text-rose-600 ml-2">Hapus</button>
                                        </form>

                                        @include('admin.criteria.modals.edit-sub')
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @include('admin.criteria.modals.tambah')
    </div>
</x-app-layout>