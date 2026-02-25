<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\LogService;

class DashboardController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();
        $activeLoans = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->with('book')
            ->get();
        
        $totalLoans = Transaction::where('member_id', $member->id)->count();
        $overdueLoans = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->where('batas_pengembalian', '<', now())
            ->count();

        // Calculate total fine
        $totalFine = 0;
        foreach ($activeLoans as $loan) {
            if ($loan->isOverdue()) {
                $totalFine += $loan->calculateDenda();
            }
        }

        return view('member.dashboard', compact('member', 'activeLoans', 'totalLoans', 'overdueLoans', 'totalFine'));
    }

    public function borrow()
    {
        $books = Book::where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->latest()
            ->paginate(12);
        
        return view('member.borrow', compact('books'));
    }

    /**
     * Proses peminjaman buku oleh member
     * Fungsi: Memproses peminjaman buku dengan validasi
     * Validasi: Ketersediaan buku, batas peminjaman, buku terlambat
     * Route: POST /member/borrow/{book}
     * View: member.borrow
     */
    public function borrowBook(Book $book)
    {
        // Ambil data member yang sedang login
        $member = Auth::guard('member')->user();

        // Validasi 1: Cek ketersediaan buku
        if (!$book->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Validasi 2: Cek batas maksimal peminjaman (3 buku)
        $activeLoans = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($activeLoans >= 3) {
            return back()->with('error', 'Maksimal peminjaman 3 buku.');
        }

        // Validasi 3: Cek apakah ada buku terlambat
        $hasOverdue = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->where('batas_pengembalian', '<', now())
            ->exists();

        if ($hasOverdue) {
            return back()->with('error', 'Anda memiliki buku yang terlambat dikembalikan.');
        }

        // Buat transaksi peminjaman baru
        $transaction = Transaction::create([
            'kode_transaksi' => 'TRX' . date('YmdHis') . rand(100, 999),
            'member_id' => $member->id,
            'book_id' => $book->id,
            'tanggal_pinjam' => now(),
            'batas_pengembalian' => now()->addDays(7), // Batas 7 hari
            'status' => 'dipinjam'
        ]);

        // Kurangi stok buku yang dipinjam
        $book->decrement('stok');

        // Log aktivitas user: peminjaman buku
        LogService::logUserActivity('member', $member->id, 'borrow', 'Meminjam buku: ' . $book->judul);
        
        // Log aktivitas sistem: transaksi peminjaman
        LogService::logTransaction('borrow', 'Member meminjam buku: ' . $book->judul, $member->id, [
            'book_id' => $book->id,
            'book_title' => $book->judul,
            'transaction_code' => $transaction->kode_transaksi
        ]);

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('member.dashboard')
            ->with('success', 'Buku "' . $book->judul . '" berhasil dipinjam! Batas pengembalian: ' . $transaction->batas_pengembalian->format('d M Y'));
    }

    public function return()
    {
        $member = Auth::guard('member')->user();
        $activeLoans = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->with('book')
            ->latest()
            ->get();
        
        return view('member.return', compact('activeLoans'));
    }

    public function bookDetail(Book $book)
    {
        return response()->json([
            'id' => $book->id,
            'kode_buku' => $book->kode_buku,
            'judul' => $book->judul,
            'pengarang' => $book->pengarang,
            'penerbit' => $book->penerbit,
            'tahun_terbit' => $book->tahun_terbit,
            'isbn' => $book->isbn,
            'kategori' => $book->kategori,
            'lokasi_rak' => $book->lokasi_rak,
            'deskripsi' => $book->deskripsi,
            'stok' => $book->stok,
            'status' => $book->status,
            'cover_image_url' => $book->cover_image_url
        ]);
    }

    /**
     * Proses pengembalian buku oleh member
     * Fungsi: Memproses pengembalian buku dengan perhitungan denda
     * Validasi: Cek status transaksi dan hitung denda otomatis
     * Route: POST /member/return/{transaction}
     * View: member.return
     */
    public function returnBook(Request $request, Transaction $transaction)
    {
        // Ambil data member yang sedang login
        $member = Auth::guard('member')->user();

        // Validasi 1: Cek kepemilikan transaksi
        if ($transaction->member_id !== $member->id) {
            return back()->with('error', 'Transaksi tidak valid.');
        }

        // Validasi 2: Cek status transaksi harus dipinjam
        if ($transaction->status !== 'dipinjam') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        // Validasi 3: Cek apakah ada denda yang belum dibayar
        if ($transaction->denda > 0 && !$transaction->canBeReturned()) {
            if ($transaction->hasPendingPayment()) {
                return back()->with('error', 'Pembayaran denda sedang diproses. Tunggu persetujuan admin.');
            } else {
                return back()->with('error', 'Bayar denda terlebih dahulu sebelum mengembalikan buku.');
            }
        }

        // Hitung denda jika terlambat
        $denda = 0;
        if (now()->greaterThan($transaction->batas_pengembalian)) {
            // Gunakan method calculateFine() dari model Transaction
            $denda = $transaction->calculateFine();
        }

        // Update transaksi: status dikembalikan, tanggal kembali, denda
        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'denda' => $denda
        ]);

        // Tambah stok buku yang dikembalikan
        $transaction->book->increment('stok');

        // Log aktivitas user: pengembalian buku
        LogService::logUserActivity('member', $member->id, 'return', 'Mengembalikan buku: ' . $transaction->book->judul);
        
        // Log aktivitas sistem: transaksi pengembalian
        LogService::logTransaction('return', 'Member mengembalikan buku: ' . $transaction->book->judul, $member->id, [
            'book_id' => $transaction->book->id,
            'book_title' => $transaction->book->judul,
            'transaction_code' => $transaction->kode_transaksi,
            'fine' => $denda,
            'days_overdue' => $denda > 0 ? $denda / 1000 : 0
        ]);

        // Redirect ke halaman kembalian dengan pesan sukses
        return redirect()->route('member.return')
            ->with('success', 'Buku "' . $transaction->book->judul . '" berhasil dikembalikan!' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda) : ''));
    }

    public function searchBooks(Request $request)
    {
        $query = $request->get('q');
        
        $books = Book::where('status', 'tersedia')
            ->where('stok', '>', 0)
            ->where(function($q) use ($query) {
                $q->where('judul', 'LIKE', '%' . $query . '%')
                  ->orWhere('pengarang', 'LIKE', '%' . $query . '%')
                  ->orWhere('penerbit', 'LIKE', '%' . $query . '%')
                  ->orWhere('kategori', 'LIKE', '%' . $query . '%');
            })
            ->latest()
            ->paginate(12);

        return view('member.borrow', compact('books', 'query'));
    }
}
