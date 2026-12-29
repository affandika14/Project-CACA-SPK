<table>
    <thead>
        <tr>
            <th style="background-color: #0369a1; color: #ffffff; font-weight: bold;">Solusi Ideal</th>
            @foreach($kriterias as $k)
                <th style="background-color: #0369a1; color: #ffffff; font-weight: bold;">{{ $k->nama_kriteria }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Ideal Positif (A+)</strong></td>
            @foreach($kriterias as $k)
                <td>{{ number_format($idealPositif[$k->id_kriteria], 4) }}</td>
            @endforeach
        </tr>
        <tr>
            <td><strong>Ideal Negatif (A-)</strong></td>
            @foreach($kriterias as $k)
                <td>{{ number_format($idealNegatif[$k->id_kriteria], 4) }}</td>
            @endforeach
        </tr>
    </tbody>
</table>

<br>

<table>
    <thead>
        <tr>
            <th style="background-color: #d97706; color: #ffffff; font-weight: bold;">Alternatif</th>
            <th style="background-color: #d97706; color: #ffffff; font-weight: bold;">D+ (Jarak Positif)</th>
            <th style="background-color: #be123c; color: #ffffff; font-weight: bold;">D- (Jarak Negatif)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alternatifs as $alt)
        <tr>
            <td>{{ $alt->nama_alternatif }}</td>
            <td>{{ number_format($dPlus[$alt->id_alternatif], 4) }}</td>
            <td>{{ number_format($dMinus[$alt->id_alternatif], 4) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>