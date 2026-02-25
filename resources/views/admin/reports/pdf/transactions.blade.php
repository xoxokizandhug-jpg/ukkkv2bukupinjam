<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info span {
            margin-right: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN TRANSAKSI PERPUSTAKAAN</h2>
        <p>SMAN Chloe</p>
        <p>Periode: {{ $startDate ?? 'Semua' }} - {{ $endDate ?? 'Semua' }}</p>
        <p>Status: {{ $status ?? 'Semua' }}</p>
    </div>

    <div class="info">
        <span>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</span>
        <span>Total Data: {{ $transactions->count() }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Siswa</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Pengembalian</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaction->kode_transaksi }}</td>
                    <td>{{ $transaction->member->nama_lengkap ?? 'Member Dihapus' }}</td>
                    <td>{{ $transaction->book->judul ?? 'Buku Dihapus' }}</td>
                    <td>{{ $transaction->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $transaction->batas_pengembalian->format('d/m/Y') }}</td>
                    <td>{{ $transaction->tanggal_kembali ? $transaction->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                    <td>{{ ucfirst($transaction->status) }}</td>
                    <td class="text-right">Rp {{ number_format($transaction->denda, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="8" class="text-right">Total Denda:</th>
                <th class="text-right">Rp {{ number_format($transactions->sum('denda'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ auth('admin')->user()->nama_lengkap }}</p>
    </div>
</body>
</html>
