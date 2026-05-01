<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Notifikasi Area -->
@if(session('success'))
    <div class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl shadow-md animate-fade-in-down">
        <svg class="w-6 h-6 text-emerald-500 mr-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
        </svg>
        <span class="text-emerald-800 font-bold">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 flex items-center p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-md animate-fade-in-down">
        <svg class="w-6 h-6 text-rose-500 mr-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
        </svg>
        <div class="flex flex-col">
            <span class="text-rose-900 font-black uppercase text-xs tracking-widest">Gagal / Tidak Konsisten</span>
            <span class="text-rose-700 font-medium">{{ session('error') }}</span>
        </div>
    </div>
@endif
        <!-- Main Card Container -->
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
            
            <!-- Header Section -->
            <div class="bg-indigo-600 py-6 px-8 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-2 bg-indigo-500 rounded-lg mr-4 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path>
                        </svg>
                    </div>
                    <h5 class="text-xl font-bold text-white tracking-tight">Matrix Perbandingan Kriteria (AHP)</h5>
                </div>
            </div>

            <div class="p-8">
                <!-- Instruction Alert (Indigo Style) -->
                <div class="flex p-5 mb-8 text-sm text-indigo-800 rounded-2xl bg-indigo-50 border border-indigo-100 items-start">
                    <svg class="flex-shrink-0 inline w-5 h-5 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <span class="font-bold">Instruksi:</span> Berikan nilai perbandingan antara kriteria di sebelah kiri dengan kriteria di sebelah kanan berdasarkan skala kepentingan (1-9).
                    </div>
                </div>

                <form action="{{ route('admin.ahp.calculate') }}" method="POST">
                    @csrf
                    <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm bg-gray-50/30">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100/80 border-b border-gray-200">
                                <tr class="text-center">
                                    <th class="px-6 py-5 font-extrabold tracking-wider">Kriteria Utama</th>
                                    <th class="px-6 py-5 font-extrabold tracking-wider w-1/3">Skala Kepentingan</th>
                                    <th class="px-6 py-5 font-extrabold tracking-wider">Kriteria Pembanding</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @php $index = 0; @endphp
                                @foreach($kriterias as $i => $kri1)
                                    @foreach($kriterias as $j => $kri2)
                                        @if($i < $j)
                                            <tr class="hover:bg-indigo-50/40 transition-all duration-200">
                                                <td class="px-6 py-6 text-right font-bold text-gray-700">
                                                    {{ $kri1->nama_kriteria }}
                                                </td>
                                                <td class="px-6 py-6">
                                                    <select name="ratio[{{ $kri1->id_kriteria }}][{{ $kri2->id_kriteria }}]" 
                                                        class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-all outline-none">
                                                        <option value="1">1 - Sama Penting</option>
                                                        <option value="2">2 - Mendekati Sedikit Lebih Penting</option>
                                                        <option value="3">3 - Sedikit Lebih Penting</option>
                                                        <option value="4">4 - Mendekati Lebih Penting</option>
                                                        <option value="5">5 - Lebih Penting</option>
                                                        <option value="6">6 - Mendekati Sangat Penting</option>
                                                        <option value="7">7 - Sangat Penting</option>
                                                        <option value="8">8 - Mendekati Mutlak Lebih Penting</option>
                                                        <option value="9">9 - Mutlak Lebih Penting</option>
                                                    </select>
                                                </td>
                                                <td class="px-6 py-6 text-left font-bold text-gray-700">
                                                    {{ $kri2->nama_kriteria }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mt-12 gap-6">
                        <button type="reset" 
                            class="w-full sm:w-auto px-8 py-4 text-sm font-semibold text-gray-600 bg-white border-2 border-gray-200 rounded-xl hover:bg-gray-100 hover:text-gray-800 transition-all active:scale-95 shadow-sm">
                            Reset Pilihan
                        </button>
                        
                        <button type="submit" 
                            class="w-full sm:w-auto px-12 py-4 text-sm font-black text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 active:bg-indigo-800 shadow-xl shadow-indigo-200/50 transition-all flex items-center justify-center group active:scale-95">
                            <svg class="w-5 h-5 mr-3 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            Proses & Validasi Konsistensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>