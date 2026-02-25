<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BooksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $category;
    protected $status;

    public function __construct($category = null, $status = null)
    {
        $this->category = $category;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Book::query();

        if ($this->category) {
            $query->where('kategori', $this->category);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('judul')->get();
    }

    public function headings(): array
    {
        return [
            'KODE BUKU',
            'JUDUL BUKU',
            'PENGARANG',
            'PENERBIT',
            'TAHUN TERBIT',
            'ISBN',
            'KATEGORI',
            'LOKASI RAK',
            'STOK',
            'STATUS',
            'DESKRIPSI'
        ];
    }

    public function map($book): array
    {
        return [
            $book->kode_buku,
            $book->judul,
            $book->pengarang,
            $book->penerbit,
            $book->tahun_terbit,
            $book->isbn,
            $book->kategori,
            $book->lokasi_rak,
            $book->stok,
            ucfirst($book->status),
            strip_tags($book->deskripsi)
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
