<table>
    <thead>
        <tr>
            <th style="background-color: #374151; color: #ffffff; font-weight: bold;">Alternatif</th>
            @foreach($kriterias as $k)
                <th style="background-color: #374151; color: #ffffff; font-weight: bold;">{{ $k->nama_kriteria }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($alternatifs as $alt)
        <tr>
            <td><strong>{{ $alt->nama_alternatif }}</strong></td>
            @foreach($kriterias as $k)
                <td>{{ number_format($normalized[$alt->id_alternatif][$k->id_kriteria], 4) }}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>