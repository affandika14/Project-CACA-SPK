<table>
    <thead>
        <tr>
            <th>Kriteria</th>
            @foreach($kriterias as $k) 
                <th>{{ $k->nama_kriteria }}</th> 
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($kriterias as $kRow)
            @php $i = $loop->index; @endphp {{-- Index baris 0, 1, 2... --}}
            <tr>
                <td><strong>{{ $kRow->nama_kriteria }}</strong></td>
                @foreach($kriterias as $kCol)
                    @php $j = $loop->index; @endphp {{-- Index kolom 0, 1, 2... --}}
                    <td>{{ number_format($matrix[$i][$j], 3) }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td>Jumlah (Total Kolom)</td>
            @foreach($kriterias as $k) 
                <td>{{ number_format($colSum[$loop->index], 3) }}</td> 
            @endforeach
        </tr>
    </tfoot>
</table>