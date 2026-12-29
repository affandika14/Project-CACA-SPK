<div x-show="openEditSub{{ $sub->id_subkriteria }}" class="fixed inset-0 z-50 overflow-y-auto" x-cloak style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="openEditSub{{ $sub->id_subkriteria }} = false"></div>

        <div class="relative bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden transform transition-all">
            <form action="{{ route('sub_criteria.update', $sub->id_subkriteria) }}" method="POST">
                @csrf 
                @method('PUT')
                <div class="bg-amber-500 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">Edit Sub-Kriteria</h3>
                </div>
                
                <div class="p-8 space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Sub-Kriteria</label>
                        <!-- ATRIBUT name="nama_subkriteria" DITAMBAHKAN & readonly DIHAPUS -->
                        <input type="text" 
                               name="nama_subkriteria" 
                               value="{{ $sub->nama_subkriteria }}" 
                               required
                               class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl py-3 px-4 shadow-sm transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1 text-rose-600">Nilai Bobot (1-4)</label>
                        <input type="number" 
                               name="bobot_subkriteria" 
                               value="{{ $sub->bobot_subkriteria }}" 
                               min="1" max="4" 
                               required 
                               class="w-full border-rose-300 focus:border-rose-500 focus:ring-rose-500 rounded-xl shadow-sm py-3 font-bold text-lg text-center transition-all">
                        <p class="mt-2 text-xs text-gray-400 italic text-center">Isi 4 untuk CPC, 3 untuk CPM, dst (Sesuai Proposal)</p>
                    </div>
                </div>

                <div class="px-8 py-6 bg-gray-50 flex justify-end space-x-3 text-gray-700">
                    <button type="button" @click="openEditSub{{ $sub->id_subkriteria }} = false" class="px-6 py-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition">Batal</button>
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-black px-8 py-2 rounded-xl shadow-lg shadow-amber-100 transition active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>