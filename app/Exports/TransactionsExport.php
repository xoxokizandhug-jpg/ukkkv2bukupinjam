<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Transaction::with(['member', 'book']);

        if ($this->startDate) {
            $query->whereDate('tanggal_pinjam', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('tanggal_pinjam', '<=', $this->endDate);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('tanggal_pinjam', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'KODE TRANSAKSI',
            'NAMA SISWA',
            'NISN',
            'JUDUL BUKU',
            'PENGARANG',
            'TANGGAL PINJAM',
            'BATAS PENGEMBALIAN',
            'TANGGAL KEMBALI',
            'STATUS',
            'DENDA (RP)',
            'KETERANGAN'
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->kode_transaksi,
            $transaction->member->nama_lengkap ?? 'Member Dihapus',
            $transaction->member->nisn ?? '-',
            $transaction->book->judul ?? 'Buku Dihapus',
            $transaction->book->pengarang ?? '-',
            $transaction->tanggal_pinjam->format('d/m/Y'),
            $transaction->batas_pengembalian->format('d/m/Y'),
            $transaction->tanggal_kembali ? $transaction->tanggal_kembali->format('d/m/Y') : '-',
            ucfirst($transaction->status),
            number_format($transaction->denda, 0, ',', '.'),
            $transaction->keterangan ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true]],
            
            // Styling the header
            'A1:K1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFE0E0E0']
                ]
            ],
        ];
    }
}
