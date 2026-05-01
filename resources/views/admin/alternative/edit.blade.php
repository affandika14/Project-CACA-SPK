<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edit Alternatif</h2>
            <p class="text-gray-600">Perbarui informasi platform digital marketing untuk akurasi data analisis.</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <!-- Card Header -->
            <div class="bg-indigo-600 py-6 px-8 flex items-center">
                <div class="p-2 bg-indigo-500 rounded-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h5 class="text-xl font-bold text-white tracking-tight">Form Edit Platform</h5>
            </div>

            <div class="p-8 sm:p-10">
                <form action="{{ route('alternative.update', $alternatif->id_alternatif) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Nama Alternatif -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Alternatif</label>
                            <input type="text" name="nama_alternatif" 
                                value="{{ $alternatif->nama_alternatif }}" 
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 transition-all" 
                                placeholder="Contoh: Instagram Ads" required>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                            <select name="category" 
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 transition-all" 
                                required>
                                @php
                                    $categories = ['Media Sosial', 'Ads Platform', 'Messenger', 'Search Engine', 'Marketplace'];
                                @endphp
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ $alternatif->category == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" 
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all"
                                placeholder="Jelaskan karakteristik utama platform...">{{ $alternatif->deskripsi }}</textarea>
                            <p class="mt-2 text-xs text-gray-400 italic">Contoh: Karakteristik utama platform untuk strategi marketing.</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-end items-center mt-10 gap-4 pt-6 border-t border-gray-50">
                        <a href="{{ route('alternative.index') }}" 
                            class="w-full sm:w-auto px-8 py-3 text-sm font-semibold text-gray-500 bg-white border-2 border-gray-100 rounded-xl hover:bg-gray-50 hover:text-gray-700 transition-all text-center">
                            Batal
                        </a>
                        <button type="submit" 
                            class="w-full sm:w-auto px-10 py-3 text-sm font-black text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center group">
                            <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>