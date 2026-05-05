<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class AhpSheetExport implements FromView, WithTitle
{
    protected $title;
    protected $view;
    protected $data;

    public function __construct($title, $view, $data)
    {
        $this->title = $title;
        $this->view  = $view;
        $this->data  = $data;
    }

    public function view(): View
    {
        return view($this->view, $this->data);
    }

    public function title(): string
    {
        return $this->title;
    }
}