<table>
    <thead>
        <tr>
            <th>Kriteria</th>
            @foreach($kriterias as $k) <th>{{ $k->nama_kriteria }}</th> @endforeach
            <th style="background-color: #fef3c7;">Bobot (Rata-rata)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kriterias as $kRow)
            @php $i = $loop->index; @endphp
            <tr>
                <td><strong>{{ $kRow->nama_kriteria }}</strong></td>
                @foreach($kriterias as $kCol)
                    @php $j = $loop->index; @endphp
                    <td>{{ number_format($matrix[$i][$j] / $colSum[$j], 3) }}</td>
                @endforeach
                {{-- Mengambil bobot kriteria langsung dari objek model --}}
                <td style="font-weight: bold;">{{ number_format($kRow->bobot, 4) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>