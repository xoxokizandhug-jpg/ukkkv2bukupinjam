<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $status;
    protected $kelas;

    public function __construct($status = null, $kelas = null)
    {
        $this->status = $status;
        $this->kelas = $kelas;
    }

    public function collection()
    {
        $query = Member::query();

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->kelas) {
            $query->where('kelas', $this->kelas);
        }

        return $query->orderBy('nama_lengkap')->get();
    }

    public function headings(): array
    {
        return [
            'NISN',
            'NAMA LENGKAP',
            'USERNAME',
            'JENIS KELAMIN',
            'KELAS',
            'JURUSAN',
            'NO TELEPON',
            'EMAIL',
            'ALAMAT',
            'STATUS',
            'TANGGAL LAHIR'
        ];
    }

    public function map($member): array
    {
        return [
            $member->nisn,
            $member->nama_lengkap,
            $member->username,
            $member->jenis_kelamin,
            $member->kelas,
            $member->jurusan,
            $member->no_telepon,
            $member->email,
            $member->alamat,
            ucfirst($member->status),
            $member->tanggal_lahir ? $member->tanggal_lahir->format('d/m/Y') : '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true]],
            
            // Styling the header
            'A1:L1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFE0E0E0']
                ]
            ],
        ];
    }
}
