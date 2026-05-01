<div x-show="openTambah" class="fixed inset-0 z-50 overflow-y-auto" x-cloak style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="openTambah = false"></div>

        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="{{ route('criteria.store') }}" method="POST">
                @csrf
                <div class="bg-indigo-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">Tambah Data Baru</h3>
                </div>
                
                <div class="px-8 py-6 space-y-5" x-data="{ isSub: '0' }">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Jenis</label>
                        <select name="is_sub" x-model="isSub" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 transition-all">
                            <option value="0">Kriteria Utama</option>
                            <option value="1">Sub-Kriteria</option>
                        </select>
                    </div>

                    <div x-show="isSub == '1'" x-transition>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Induk Kriteria</label>
                        <select name="parent_id" class="w-full border-gray-300 rounded-xl py-3 shadow-sm">
                            @foreach($kriterias as $p)
                                <option value="{{ $p->id_kriteria }}">{{ $p->nama_kriteria }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama</label>
                        <input type="text" name="nama_kriteria" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi Kriteria</label>
                        <textarea name="deskripsi" rows="3" placeholder="Jelaskan detail kriteria ini..." class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm"></textarea>
                    </div>
                </div>

                <div class="px-8 py-6 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" @click="openTambah = false" class="px-6 py-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition">Batal</button>
                    <button type="submit" class="px-8 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition active:scale-95">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>