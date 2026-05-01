<form action="{{ route('criteria.calculate') }}" method="POST">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered text-center" id="matrixTable">
            <thead class="table-dark">
                <tr>
                    <th>Kriteria</th>
                    @foreach($criterias as $c)
                        <th>{{ $c->code }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($criterias as $row)
                <tr>
                    <td class="fw-bold table-light">{{ $row->code }}</td>
                    @foreach($criterias as $col)
                        <td>
                           @if($row->id == $col->id)
    <input type="text" name="cmp[{{ $row->id }}][{{ $col->id }}]" class="form-control text-center bg-light" value="1.000" readonly>
@else
    <input type="number" 
           step="any" 
           name="cmp[{{ $row->id }}][{{ $col->id }}]" 
           class="form-control text-center cell-input" 
           {{-- Format 3 digit di belakang koma --}}
           value="{{ isset($comparisons[$row->id . '-' . $col->id]) ? number_format($comparisons[$row->id . '-' . $col->id]->value, 3, '.', '') : '' }}" 
           required>
@endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-secondary fw-bold">
    <tr>
        <td>Jumlah</td>
        @foreach($criterias as $index => $c)
            {{-- Bagian ini akan diisi otomatis oleh JavaScript yang saya berikan sebelumnya --}}
            <td id="total-col-{{ $index }}">0.000</td>
        @endforeach
    </tr>
</tfoot>
        </table>
    </div>
    <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary">Simpan & Hitung Konsistensi</button>
    </div>
</form>

<script>
    function calculateTotals() {
        const table = document.getElementById('matrixTable');
        const numCols = {{ count($criterias) }};
        
        for (let j = 0; j < numCols; j++) {
            let sum = 0;
            // Mengambil cell di kolom kriteria (nth-child dimulai dari 2 karena kolom 1 adalah label)
            const cells = table.querySelectorAll(`tbody tr td:nth-child(${j + 2})`);
            
            cells.forEach(cell => {
                const input = cell.querySelector('input[type="number"], input[type="text"]');
                if (input) {
                    let val = parseFloat(input.value);
                    if (!isNaN(val)) {
                        sum += val;
                    }
                }
            });
            
            const totalCell = document.getElementById(`total-col-${j}`);
            if (totalCell) {
                // ToFixed(3) memaksa tampilan 3 digit desimal (misal 17.000)
                totalCell.innerText = sum.toLocaleString('en-US', { minimumFractionDigits: 3, maximumFractionDigits: 3 });
            }
        }
    }

    document.addEventListener('DOMContentLoaded', calculateTotals);
    
    document.getElementById('matrixTable').addEventListener('input', function(e) {
        if (e.target.classList.contains('cell-input')) {
            calculateTotals();
        }
    });
</script>