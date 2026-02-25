<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Member;
use App\Models\Book;
use Carbon\Carbon;

class OverdueTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil member dan buku yang sudah ada
        $member = Member::first();
        $book = Book::first();

        if ($member && $book) {
            // Buat transaksi yang terlambat (dipinjam 10 hari yang lalu, batas 7 hari)
            $overdueTransaction = Transaction::create([
                'kode_transaksi' => 'TRX-OVERDUE-001',
                'member_id' => $member->id,
                'book_id' => $book->id,
                'tanggal_pinjam' => Carbon::now()->subDays(10), // Dipinjam 10 hari lalu
                'batas_pengembalian' => Carbon::now()->subDays(3), // Batas 3 hari lalu (terlambat 3 hari)
                'tanggal_kembali' => null, // Belum dikembalikan
                'status' => 'dipinjam',
                'denda' => 0, // Akan dihitung otomatis
                'keterangan' => 'Contoh transaksi terlambat'
            ]);

            // Kurangi stok buku
            $book->decrement('stok');

            $this->command->info('Contoh transaksi terlambat berhasil dibuat:');
            $this->command->info('Kode Transaksi: ' . $overdueTransaction->kode_transaksi);
            $this->command->info('Anggota: ' . $member->nama_lengkap);
            $this->command->info('Buku: ' . $book->judul);
            $this->command->info('Terlambat: ' . abs($overdueTransaction->days_remaining) . ' hari');
            $this->command->info('Denda: Rp ' . number_format($overdueTransaction->calculateFine()));
        } else {
            $this->command->error('Member atau Book tidak ditemukan. Jalankan MemberSeeder dan BookSeeder terlebih dahulu.');
        }
    }
}
