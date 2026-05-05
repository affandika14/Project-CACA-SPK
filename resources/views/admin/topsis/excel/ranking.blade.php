<table>
    <thead>
        <tr>
            <th style="background-color: #1f2937; color: #ffffff; font-weight: bold;">Rank</th>
            <th style="background-color: #1f2937; color: #ffffff; font-weight: bold;">Alternatif Platform</th>
            <th style="background-color: #1f2937; color: #ffffff; font-weight: bold;">Nilai Preferensi (V)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($results as $index => $res)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $res['nama'] }}</td>
            <td>{{ number_format($res['v'], 4) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>