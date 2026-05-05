<table>
    <thead>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: center; background-color: #e0f2fe;">
                DETAIL VALIDASI KONSISTENSI
            </th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Consistency Index (CI)</strong></td>
            <td>{{ number_format($ci, 4) }}</td>
        </tr>
        <tr>
            <td><strong>Random Index (RI) n={{ $n }}</strong></td>
            <td>{{ number_format($ri, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Consistency Ratio (CR)</strong></td>
            <td>{{ number_format($cr, 4) }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td style="font-weight: bold; color: {{ $cr <= 0.1 ? '#059669' : '#e11d48' }};">
                {{ $cr <= 0.1 ? 'KONSISTEN (Valid)' : 'TIDAK KONSISTEN (Harap Input Ulang)' }}
            </td>
        </tr>
    </tbody>
</table>