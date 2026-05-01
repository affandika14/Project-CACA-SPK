<!-- resources/views/admin/criteria/modals/edit-kriteria.blade.php -->
<div x-show="openEditKri{{ $k->id_kriteria }}" 
    class="fixed inset-0 z-50 overflow-y-auto" 
    x-cloak
    style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-75" @click="openEditKri{{ $k->id_kriteria }} = false"></div>

        <!-- Modal Content -->
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="{{ route('criteria.update', $k->id_kriteria) }}" method="POST">
                @csrf 
                @method('PUT')
                
                <!-- Header -->
                <div class="bg-amber-500 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Kriteria Utama
                    </h3>
                    <button type="button" @click="openEditKri{{ $k->id_kriteria }} = false" class="text-white hover:text-amber-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-8 py-6 space-y-5 text-left">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" 
                            value="{{ $k->nama_kriteria }}" 
                            class="w-full border-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-xl shadow-sm py-3 transition-all" 
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" 
                            class="w-full border-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-xl shadow-sm transition-all" 
                            placeholder="Masukkan penjelasan kriteria...">{{ $k->deskripsi }}</textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-8 py-6 bg-gray-50 flex justify-end items-center space-x-3">
                    <button type="button" @click="openEditKri{{ $k->id_kriteria }} = false" 
                        class="px-6 py-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition font-sans">
                        Batal
                    </button>
                    <button type="submit" 
                        class="px-8 py-2 bg-amber-500 hover:bg-amber-600 text-white font-black rounded-xl shadow-lg shadow-amber-100 transition active:scale-95">
                        Update Kriteria
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>