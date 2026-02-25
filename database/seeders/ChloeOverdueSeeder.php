<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Member;
use App\Models\Book;
use Carbon\Carbon;

class ChloeOverdueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari member dengan username chloe
        $chloe = Member::where('username', 'chloe')->first();
        
        if (!$chloe) {
            $this->command->error('Member dengan username "chloe" tidak ditemukan!');
            return;
        }

        // Ambil beberapa buku untuk contoh
        $books = Book::take(3)->get();
        
        if ($books->count() < 3) {
            $this->command->error('Jumlah buku kurang dari 3. Tambahkan buku terlebih dahulu!');
            return;
        }

        // Buat 3 transaksi terlambat untuk Chloe
        $overdueTransactions = [
            [
                'kode_transaksi' => 'TRX-CHLOE-001',
                'book_index' => 0,
                'days_overdue' => 2, // Terlambat 2 hari
                'borrow_days_ago' => 9
            ],
            [
                'kode_transaksi' => 'TRX-CHLOE-002', 
                'book_index' => 1,
                'days_overdue' => 5, // Terlambat 5 hari
                'borrow_days_ago' => 12
            ],
            [
                'kode_transaksi' => 'TRX-CHLOE-003',
                'book_index' => 2, 
                'days_overdue' => 1, // Terlambat 1 hari
                'borrow_days_ago' => 8
            ]
        ];

        foreach ($overdueTransactions as $transData) {
            $book = $books[$transData['book_index']];
            
            // Buat transaksi terlambat
            $transaction = Transaction::create([
                'kode_transaksi' => $transData['kode_transaksi'],
                'member_id' => $chloe->id,
                'book_id' => $book->id,
                'tanggal_pinjam' => Carbon::now()->subDays($transData['borrow_days_ago']),
                'batas_pengembalian' => Carbon::now()->subDays($transData['days_overdue']),
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
                'denda' => 0,
                'keterangan' => "Contoh transaksi terlambat {$transData['days_overdue']} hari"
            ]);

            // Kurangi stok buku
            $book->decrement('stok');

            $this->command->info("✅ Transaksi terlambat dibuat:");
            $this->command->info("   Kode: {$transaction->kode_transaksi}");
            $this->command->info("   Buku: {$book->judul}");
            $this->command->info("   Terlambat: {$transData['days_overdue']} hari");
            $this->command->info("   Denda: Rp " . number_format($transaction->calculateFine()));
            $this->command->info("   ---");
        }

        $this->command->info("🎉 Berhasil membuat 3 transaksi terlambat untuk Chloe!");
        $this->command->info("📱 Login dengan username: chloe, password: 123456");
        $this->command->info("📚 Menuju 'Kembalikan Buku' untuk melihat contoh transaksi terlambat");
    }
}
