<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\Member;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Book::where('status', 'tersedia')->where('stok', '>', 0)->get();
        $members = Member::where('status', 'aktif')->get();
        
        $transactions = [];
        $transactionId = 1;
        
        // Create 50 dummy transactions
        for ($i = 0; $i < 50; $i++) {
            $book = $books->random();
            $member = $members->random();
            
            $tanggalPinjam = date('Y-m-d', rand(strtotime('-30 days'), strtotime('-1 day')));
            $batasPengembalian = date('Y-m-d', strtotime($tanggalPinjam . ' +7 days'));
            
            // Random status: 70% dikembalikan, 20% dipinjam, 10% terlambat
            $statusRand = rand(1, 100);
            if ($statusRand <= 70) {
                $status = 'dikembalikan';
                $tanggalKembali = date('Y-m-d', rand(strtotime($tanggalPinjam), strtotime($batasPengembalian . ' +3 days')));
                $denda = (strtotime($tanggalKembali) > strtotime($batasPengembalian)) ? rand(1000, 5000) : 0;
            } elseif ($statusRand <= 90) {
                $status = 'dipinjam';
                $tanggalKembali = null;
                $denda = 0;
            } else {
                $status = 'terlambat';
                $tanggalKembali = date('Y-m-d', strtotime($batasPengembalian . ' +' . rand(1, 5) . ' days'));
                $denda = rand(2000, 10000);
            }
            
            Transaction::create([
                'kode_transaksi' => 'TRX' . str_pad($transactionId, 5, '0', STR_PAD_LEFT),
                'member_id' => $member->id,
                'book_id' => $book->id,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'batas_pengembalian' => $batasPengembalian,
                'status' => $status,
                'denda' => $denda,
                'keterangan' => 'Transaksi peminjaman buku ' . $book->judul
            ]);
            
            $transactionId++;
        }
    }
}
