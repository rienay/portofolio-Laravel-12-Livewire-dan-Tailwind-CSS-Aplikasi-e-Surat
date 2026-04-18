<?php

namespace App\Livewire\Export;

use App\Exports\LetterExport;
use Livewire\Attributes\Title;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    public $from_date;
    public $to_date;
    public $month;
    public $alertMessage;

    public function export()
    {
        if (!$this->from_date && !$this->to_date && !$this->month) {
            $this->alertMessage = 'Silakan pilih rentang tanggal atau bulan terlebih dahulu.';
            return;
        }

        if (($this->from_date && !$this->to_date) || (!$this->from_date && $this->to_date)) {
            $this->alertMessage = 'Dari Tanggal dan Sampai Tanggal harus dipilih berpasangan.';
            return;
        }

        $this->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'month' => 'nullable|date_format:Y-m',
        ]);

        $this->alertMessage = null;

        return Excel::download(
            new LetterExport($this->from_date, $this->to_date, $this->month),
            'export_data_surat.xlsx'
        );
    }

    #[Title('Export Data Surat')]
    public function render()
    {
        return view('livewire.export.index');
    }
}
