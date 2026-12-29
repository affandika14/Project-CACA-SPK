<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TopsisExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(array $data) {
        $this->data = $data;
    }

    public function sheets(): array {
    return [
        new AhpSheetExport('1. Ranking Akhir', 'admin.topsis.excel.ranking', $this->data),
        new AhpSheetExport('2. Matriks Keputusan', 'admin.topsis.excel.matrix', $this->data),
        new AhpSheetExport('3. Matriks Normalisasi', 'admin.topsis.excel.normalized', $this->data), // Tambahkan ini
        new AhpSheetExport('4. Normalisasi Terbobot', 'admin.topsis.excel.weighted', $this->data),
        new AhpSheetExport('5. Solusi Ideal & Jarak', 'admin.topsis.excel.ideal', $this->data),
    ];
}
}