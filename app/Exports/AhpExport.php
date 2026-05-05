<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AhpExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new AhpSheetExport('1. Matriks Perbandingan', 'admin.ahp.excel.perbandingan', $this->data),
            new AhpSheetExport('2. Normalisasi & Bobot', 'admin.ahp.excel.normalisasi', $this->data),
            new AhpSheetExport('3. Validasi Konsistensi', 'admin.ahp.excel.konsistensi', $this->data),
        ];
    }
}