<!-- riwayat SUDAH TIDAK TERPAKAI KARENA SUDAH DIPINDAH KE HISTORY KYKNYA-->
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-2xl mr-4 shadow-sm">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Arsip Riwayat Resmi</h3>
                    <p class="text-gray-500 text-sm italic">Log perhitungan global sistem (Admin Mode).</p>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100 mb-10 p-6 sm:p-8">
            <form action="{{ route('admin.topsis.riwayat') }}" method="GET">
                <div class="flex flex-col md:flex-row items-end gap-4">
                    <div class="w-full md:w-1/3">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Tanggal Perhitungan:</label>
                        <select name="tanggal" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 transition-all">
                            <option value="">-- Tampilkan Semua --</option>
                            @foreach($daftarTanggal as $tgl)
                                <option value="{{ $tgl }}" {{ request('tanggal') == $tgl ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($tgl)->format('d F Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2 w-full md:w-auto">
                        <button type="submit" class="flex-1 md:flex-none px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-100 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            Filter
                        </button>
                        @if(request('tanggal'))
                            <a href="{{ route('admin.topsis.riwayat') }}" class="flex-1 md:flex-none px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition text-center flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- History Content -->
        @if($riwayat->isEmpty())
            <div class="bg-blue-50 border-2 border-blue-100 rounded-3xl p-10 text-center">
                <svg class="w-16 h-16 text-blue-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-blue-700 font-bold text-lg">Data riwayat tidak ditemukan untuk kategori Admin.</p>
            </div>
        @else
            <div class="space-y-12">
                @foreach($riwayat as $tanggal => $group)
                    <div class="relative">
                        <!-- Sesi Header -->
                        <div class="flex items-center mb-6">
                            <div class="bg-indigo-600 h-10 w-2 rounded-full mr-4 shadow-lg shadow-indigo-200"></div>
                            <h5 class="text-xl font-black text-indigo-900 uppercase tracking-tight">
                                Sesi: {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}
                            </h5>
                        </div>

                        <!-- Table Card -->
                        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 border-b border-gray-100">
                                    <tr class="text-center">
                                        <th class="px-6 py-4 font-bold w-32">Rank</th>
                                        <th class="px-6 py-4 font-bold text-left">Platform Alternatif</th>
                                        <th class="px-6 py-4 font-bold w-64 rounded-tr-3xl">Skor (V)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach($group as $item)
                                    <tr class="transition-colors {{ $item->peringkat == 1 ? 'bg-amber-50/50' : 'hover:bg-gray-50' }}">
                                        <td class="px-6 py-6 text-center">
                                            @if($item->peringkat == 1)
                                                <span class="inline-flex items-center px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full font-black text-xs ring-1 ring-amber-200 shadow-sm">
                                                    🏆 1
                                                </span>
                                            @else
                                                <span class="font-black text-gray-300 text-xl tracking-tighter">#{{ $item->peringkat }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-6 font-extrabold text-gray-800 text-lg tracking-tight uppercase">
                                            {{ $item->nama_alternatif }}
                                        </td>
                                        <td class="px-6 py-6 text-center">
                                            <span class="font-mono font-black text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg">
                                                {{ number_format($item->nilai_preferensi, 4) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>