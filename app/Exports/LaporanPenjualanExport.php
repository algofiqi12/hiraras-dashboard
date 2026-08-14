<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPenjualanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Ambil data transaksi selesai pada rentang tanggal terpilih.
     */
    public function collection()
    {
        return Transaksi::with(['kasir'])
            ->whereBetween('created_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->latest()
            ->get();
    }

    /**
     * Heading / Header baris pertama Excel.
     */
    public function headings(): array
    {
        return [
            'Kode Transaksi',
            'Tanggal & Waktu',
            'Kasir',
            'Metode Pembayaran',
            'Status',
            'Total Belanja (Rp)',
        ];
    }

    /**
     * Mapping data model ke baris Excel.
     */
    public function map($transaksi): array
    {
        return [
            $transaksi->kode_transaksi,
            $transaksi->created_at->format('d-m-Y H:i'),
            $transaksi->kasir->name ?? '-',
            strtoupper($transaksi->metode_pembayaran),
            strtoupper($transaksi->status),
            (float)$transaksi->total,
        ];
    }

    /**
     * Styling untuk worksheet Excel.
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
