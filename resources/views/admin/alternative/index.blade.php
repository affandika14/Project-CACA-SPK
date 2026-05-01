<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ openTambah: false }">
        <!-- Header & Action -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kelola Data Alternatif</h2>
                <p class="text-gray-600">Daftar platform digital marketing sebagai objek analisis.</p>
            </div>
            <button @click="openTambah = true" 
                class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition shadow-lg shadow-emerald-100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Alternatif
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-white uppercase bg-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-center">No</th>
                            <th class="px-6 py-4">Nama Alternatif</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($alternatifs as $a)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center font-medium text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800">{{ $a->nama_alternatif }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                    {{ $a->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 leading-relaxed">{{ $a->deskripsi }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center space-x-3">
                                    <a href="{{ route('alternative.edit', $a->id_alternatif) }}" 
                                        class="text-amber-500 hover:text-amber-600 transition-colors p-2 bg-amber-50 rounded-lg"
                                        title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    
                                    <form action="{{ route('alternative.destroy', $a->id_alternatif) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                            class="text-rose-500 hover:text-rose-600 transition-colors p-2 bg-rose-50 rounded-lg"
                                            onclick="return confirm('Hapus data ini?')"
                                            title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah (Alpine.js) -->
        <div x-show="openTambah" 
            class="fixed inset-0 z-50 overflow-y-auto" 
            x-cloak
            style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-75" @click="openTambah = false"></div>

                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form action="{{ route('alternative.store') }}" method="POST">
                        @csrf
                        <div class="bg-indigo-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">Tambah Alternatif Baru</h3>
                        </div>
                        
                        <div class="px-8 py-6 space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Alternatif</label>
                                <input type="text" name="nama_alternatif" required 
                                    placeholder="Contoh: Instagram Ads"
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kategori</label>
                                <select name="category" required
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3">
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <option value="Media Sosial">Media Sosial</option>
                                    <option value="Ads Platform">Ads Platform</option>
                                    <option value="Messenger">Messenger</option>
                                    <option value="Search Engine">Search Engine</option>
                                    <option value="Marketplace">Marketplace</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                                <textarea name="deskripsi" required rows="3"
                                    placeholder="Penjelasan singkat mengenai platform ini"
                                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm"></textarea>
                            </div>
                        </div>

                        <div class="px-8 py-6 bg-gray-50 flex justify-end space-x-3">
                            <button type="button" @click="openTambah = false" 
                                class="px-6 py-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition">
                                Batal
                            </button>
                            <button type="submit" 
                                class="px-8 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-100 transition">
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>