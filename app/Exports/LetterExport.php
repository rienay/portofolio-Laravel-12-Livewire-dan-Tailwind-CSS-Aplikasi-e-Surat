<?php

namespace App\Exports;

use App\Models\Letter;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Carbon;

class LetterExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $fromDate, $toDate, $month;

    public function __construct($fromDate = null, $toDate = null, $month = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->month = $month;
    }

    public function collection()
    {
        $query = Letter::with('user', 'approvedByUser');

        if ($this->fromDate && $this->toDate) {
            $start = Carbon::parse($this->fromDate)->startOfDay();
            $end = Carbon::parse($this->toDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        } elseif ($this->month) {
            $query->whereMonth('created_at', date('m', strtotime($this->month)))
                ->whereYear('created_at', date('Y', strtotime($this->month)));
        }

        return $query->get();
    }

    public function map($surat): array
    {
        return [
            optional($surat->user)->name,
            $surat->nama,
            $surat->tempat_lahir,
            $surat->tanggal_lahir,
            $surat->jenis_kelamin,
            $surat->status_perkawinan,
            $surat->agama,
            $surat->pekerjaan,
            $surat->nik,
            $surat->alamat,
            $surat->nomor,
            $surat->tahun,
            $surat->keperluan,
            $surat->tanggal_surat,
            $surat->jenis_surat,
            $surat->status,
            optional($surat->approvedByUser)->name,
        ];
    }

    public function headings(): array
    {
        return [
            'Nama Pemohon',
            'Nama Dalam Surat',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Status Perkawinan',
            'Agama',
            'Pekerjaan',
            'NIK',
            'Alamat',
            'Nomor Surat',
            'Tahun',
            'Keperluan',
            'Tanggal Surat',
            'Jenis Surat',
            'Status',
            'Disetujui Oleh'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['rgb' => '4F81BD']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Border semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
    }
}
