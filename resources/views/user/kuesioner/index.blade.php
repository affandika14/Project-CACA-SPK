<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            <!-- Header -->
            <div class="bg-indigo-600 py-8 px-6 text-center">
                <h4 class="text-2xl font-extrabold text-white mb-1">Kuesioner Strategi Digital Marketing</h4>
                <p class="text-indigo-100 text-sm opacity-90">Bantu kami memahami bisnis Anda untuk rekomendasi yang tepat</p>
            </div>
            
            <div class="p-6 sm:p-10">
                <form action="{{ route('user.kuesioner.proses') }}" method="POST" id="kuesionerForm">
                    @csrf
                    
                    <!-- STEP 1: Profil & Prioritas Strategis -->
                    <div class="step block" id="step1">
                        <div class="flex items-center mb-8 pb-2 border-b border-gray-100">
                            <span class="flex items-center justify-center w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full font-bold mr-3 text-sm">1</span>
                            <h5 class="text-xl font-bold text-gray-800">Profil & Prioritas Utama</h5>
                        </div>
                        
                        <div class="mb-8">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Usaha / Brand</label>
                            <input type="text" name="nama_usaha" 
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm placeholder-gray-400 py-3" 
                                placeholder="Contoh: Mealbycafi" required>
                        </div>

                        <div class="mb-10">
                            <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">Apa fokus utama bisnis Anda saat ini?</label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Hemat Biaya -->
                                <label class="relative flex flex-col items-center p-5 border-2 border-gray-100 rounded-2xl cursor-pointer hover:bg-indigo-50 transition group peer-checked:border-indigo-500">
                                    <input type="radio" name="prioritas_utama" id="prio_biaya" value="biaya" class="peer hidden" required>
                                    <div class="mb-3 text-gray-400 group-hover:text-indigo-500 peer-checked:text-indigo-600 transition-colors">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    </div>
                                    <span class="text-sm font-bold text-gray-600 peer-checked:text-indigo-600">Hemat Biaya</span>
                                    <!-- Border Highlight -->
                                    <div class="absolute inset-0 border-2 border-transparent peer-checked:border-indigo-500 rounded-2xl pointer-events-none"></div>
                                </label>

                                <!-- Seimbang -->
                                <label class="relative flex flex-col items-center p-5 border-2 border-gray-100 rounded-2xl cursor-pointer hover:bg-indigo-50 transition group">
                                    <input type="radio" name="prioritas_utama" id="prio_seimbang" value="seimbang" class="peer hidden">
                                    <div class="mb-3 text-gray-400 group-hover:text-indigo-500 peer-checked:text-indigo-600 transition-colors">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                                    </div>
                                    <span class="text-sm font-bold text-gray-600 peer-checked:text-indigo-600">Seimbang</span>
                                    <div class="absolute inset-0 border-2 border-transparent peer-checked:border-indigo-500 rounded-2xl pointer-events-none"></div>
                                </label>

                                <!-- Jangkauan Luas -->
                                <label class="relative flex flex-col items-center p-5 border-2 border-gray-100 rounded-2xl cursor-pointer hover:bg-indigo-50 transition group">
                                    <input type="radio" name="prioritas_utama" id="prio_jangkauan" value="jangkauan" class="peer hidden">
                                    <div class="mb-3 text-gray-400 group-hover:text-indigo-500 peer-checked:text-indigo-600 transition-colors">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                                    </div>
                                    <span class="text-sm font-bold text-gray-600 peer-checked:text-indigo-600">Jangkauan Luas</span>
                                    <div class="absolute inset-0 border-2 border-transparent peer-checked:border-indigo-500 rounded-2xl pointer-events-none"></div>
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition flex items-center shadow-lg shadow-indigo-200" onclick="nextStep(2)">
                                Lanjut
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: Kondisi Operasional -->
                    <div class="step hidden" id="step2">
                        <div class="flex items-center mb-8 pb-2 border-b border-gray-100">
                            <span class="flex items-center justify-center w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full font-bold mr-3 text-sm">2</span>
                            <h5 class="text-xl font-bold text-gray-800">Kondisi Operasional</h5>
                        </div>
                        
                        <div class="space-y-6">
                            @foreach(['Anggaran Iklan' => 'budget', 'Kemampuan Konten' => 'konten', 'Target Jangkauan' => 'target'] as $label => $name)
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $label }}</label>
                                <select name="{{ $name }}" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl py-3 shadow-sm">
                                    <option value="1">Rendah (Terbatas)</option>
                                    <option value="3" selected>Sedang (Menengah)</option>
                                    <option value="5">Tinggi (Sangat Siap/Besar)</option>
                                </select>
                            </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between mt-10 pt-6 border-t border-gray-50">
                            <button type="button" class="text-gray-500 font-semibold px-6 py-3 rounded-xl hover:bg-gray-50 transition" onclick="nextStep(1)">
                                Kembali
                            </button>
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold py-3 px-10 rounded-xl transition shadow-lg shadow-emerald-200 flex items-center">
                                Dapatkan Rekomendasi
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function nextStep(step) {
            // Sembunyikan semua step
            document.querySelectorAll('.step').forEach(s => {
                s.classList.add('hidden');
                s.classList.remove('block');
            });
            // Tampilkan step yang dipilih
            const currentStep = document.getElementById('step' + step);
            currentStep.classList.remove('hidden');
            currentStep.classList.add('block');
        }
    </script>
</x-app-layout>