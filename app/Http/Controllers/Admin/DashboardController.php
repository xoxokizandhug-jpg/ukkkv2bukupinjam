<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Transaction;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeTransactions = Transaction::where('status', 'dipinjam')->count();
        $overdueTransactions = Transaction::where('status', 'dipinjam')
            ->where('batas_pengembalian', '<', now())
            ->count();

        // Get recent activities for display
        $recentActivities = [
            (object) [
                'created_at' => now()->subMinutes(30),
                'user_name' => Auth::guard('admin')->user()->nama_lengkap,
                'action' => 'Create',
                'description' => 'Menambah buku baru',
                'type_color' => 'primary'
            ],
            (object) [
                'created_at' => now()->subHours(2),
                'user_name' => 'Chloe',
                'action' => 'Borrow',
                'description' => 'Meminjam buku',
                'type_color' => 'info'
            ],
            (object) [
                'created_at' => now()->subHours(5),
                'user_name' => 'Ahmad',
                'action' => 'Return',
                'description' => 'Mengembalikan buku',
                'type_color' => 'success'
            ]
        ];

        return view('admin.dashboard', compact(
            'totalBooks', 
            'totalMembers', 
            'activeTransactions', 
            'overdueTransactions',
            'recentActivities'
        ));
    }

    /**
     * Menampilkan daftar buku dengan filter
     * Fungsi: Menampilkan buku aktif, buku dihapus, atau semua buku
     * Filter: active, trashed, all
     * Route: GET /admin/books
     */
    public function books(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        try {
            switch ($filter) {
                case 'active':
                    $books = Book::whereNull('deleted_at')->latest()->paginate(10);
                    break;
                case 'trashed':
                    $books = Book::onlyTrashed()->latest()->paginate(10);
                    break;
                default:
                    $books = Book::withTrashed()->latest()->paginate(10);
                    break;
            }
        } catch (\Exception $e) {
            // Jika soft delete belum di-setup, gunakan query biasa
            $books = Book::latest()->paginate(10);
        }
        
        return view('admin.books.index', compact('books'));
    }

    public function members()
    {
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function transactions()
    {
        $transactions = Transaction::with(['member', 'book'])
            ->latest()
            ->paginate(10);
        return view('admin.transactions.index', compact('transactions'));
    }

    // Book CRUD methods
    public function createBook()
    {
        return view('admin.books.create');
    }

    /**
     * Menambah buku baru
     * Fungsi: Proses penambahan buku dengan upload cover image
     * Validasi: Semua field wajib diisi, cover image opsional
     * Route: POST /admin/books
     */
    public function storeBook(Request $request)
    {
        // Validasi data input buku
        $request->validate([
            'kode_buku' => 'required|unique:books',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:20',
            'kategori' => 'required|string|in:fiksi,nonfiksi,pelajaran,referensi,lainnya',
            'lokasi_rak' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,tidak_tersedia',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        
        // Handle upload cover image
        if ($request->hasFile('cover_image')) {
            $coverImage = $request->file('cover_image');
            $coverName = time() . '_' . $coverImage->getClientOriginalName();
            $coverImage->storeAs('covers', $coverName, 'public');
            $data['cover_image'] = $coverName;
        }

        // Simpan buku baru ke database
        $book = Book::create($data);

        // Log aktivitas admin: menambah buku
        LogService::logAdminActivity('create_book', 'Menambah buku baru: ' . $book->judul, 'books', [
            'book_id' => $book->id,
            'kode_buku' => $book->kode_buku,
            'judul' => $book->judul,
            'pengarang' => $book->pengarang,
            'penerbit' => $book->penerbit,
            'stok' => $book->stok
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Mengupdate data buku
     * Fungsi: Proses update buku dengan handle cover image baru
     * Validasi: Sama seperti create, tapi kode_buku harus unique kecuali buku ini
     * Route: PUT /admin/books/{book}
     */
    public function updateBook(Request $request, Book $book)
    {
        // Validasi data input buku
        $request->validate([
            'kode_buku' => 'required|unique:books,kode_buku,' . $book->id,
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:20',
            'kategori' => 'required|string|in:fiksi,nonfiksi,pelajaran,referensi,lainnya',
            'lokasi_rak' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,tidak_tersedia',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Simpan data lama untuk logging
        $oldData = $book->toArray();

        $data = $request->all();
        
        // Handle upload cover image baru
        if ($request->hasFile('cover_image')) {
            // Hapus cover image lama jika ada
            if ($book->cover_image) {
                Storage::disk('public')->delete('covers/' . $book->cover_image);
            }
            
            $coverImage = $request->file('cover_image');
            $coverName = time() . '_' . $coverImage->getClientOriginalName();
            $coverImage->storeAs('covers', $coverName, 'public');
            $data['cover_image'] = $coverName;
        }

        // Update data buku
        $book->update($data);

        // Log aktivitas admin: update buku
        LogService::logAdminActivity('update_book', 'Mengupdate buku: ' . $book->judul, 'books', [
            'book_id' => $book->id,
            'old_data' => $oldData,
            'new_data' => $data
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Menghapus buku (Soft Delete)
     * Fungsi: Soft delete buku dengan validasi
     * Validasi: Cek apakah buku sedang dipinjam
     * Route: DELETE /admin/books/{book}
     */
    public function deleteBook(Book $book)
    {
        // Cek apakah buku sedang dipinjam
        $activeLoans = Transaction::where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($activeLoans > 0) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam!');
        }

        // Simpan data buku untuk logging
        $bookData = $book->toArray();

        // Soft delete buku (tidak hapus permanen)
        $book->delete();

        // Log aktivitas admin: hapus buku
        LogService::logAdminActivity('delete_book', 'Menghapus buku: ' . $book->judul, 'books', [
            'deleted_book_data' => $bookData
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Menampilkan form edit buku
     * Fungsi: Menampilkan halaman edit buku
     * Route: GET /admin/books/{book}/edit
     */
    public function editBook(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    /**
     * Restore buku yang dihapus (Soft Delete)
     * Fungsi: Mengembalikan buku yang dihapus
     * Route: POST /admin/books/{book}/restore
     */
    public function restoreBook($id)
    {
        $book = Book::withTrashed()->find($id);
        
        if (!$book) {
            return back()->with('error', 'Buku tidak ditemukan!');
        }

        if (!$book->trashed()) {
            return back()->with('error', 'Buku tidak dihapus!');
        }

        // Restore buku
        $book->restore();

        // Log aktivitas admin: restore buku
        LogService::logAdminActivity('restore_book', 'Mengembalikan buku: ' . $book->judul, 'books', [
            'restored_book_data' => $book->toArray()
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Hapus permanen buku (Force Delete)
     * Fungsi: Hapus permanen buku dari database
     * Validasi: Hanya bisa dilakukan jika buku sudah dihapus
     * Route: DELETE /admin/books/{book}/force-delete
     */
    public function forceDeleteBook($id)
    {
        $book = Book::withTrashed()->find($id);
        
        if (!$book) {
            return back()->with('error', 'Buku tidak ditemukan!');
        }

        if (!$book->trashed()) {
            return back()->with('error', 'Buku harus dihapus terlebih dahulu!');
        }

        // Cek apakah buku sedang dipinjam
        $activeLoans = Transaction::where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($activeLoans > 0) {
            return back()->with('error', 'Buku tidak dapat dihapus permanen karena sedang dipinjam!');
        }

        // Hapus cover image jika ada
        if ($book->cover_image) {
            Storage::disk('public')->delete('covers/' . $book->cover_image);
        }

        // Simpan data buku untuk logging
        $bookData = $book->toArray();

        // Force delete buku
        $book->forceDelete();

        // Log aktivitas admin: force delete buku
        LogService::logAdminActivity('force_delete_book', 'Menghapus permanen buku: ' . $book->judul, 'books', [
            'permanently_deleted_book_data' => $bookData
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus permanen!');
    }

    /**
     * Menampilkan form tambah member
     * Fungsi: Menampilkan halaman tambah member
     * Route: GET /admin/members/create
     */
    public function createMember()
    {
        return view('admin.members.create');
    }

    /**
     * Menambah member baru
     * Fungsi: Proses penambahan member baru
     * Validasi: Semua field member wajib diisi sesuai aturan
     * Logging: Mencatat aktivitas create member
     * Route: POST /admin/members
     */
    public function storeMember(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:members',
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|unique:members|max:255',
            'password' => 'required|string|min:6',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:members|max:255',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date'
        ]);

        $data = $request->all();
        $data['password'] = bcrypt($request->password);
        
        // Simpan member baru ke database
        $member = Member::create($data);

        // Log aktivitas admin: menambah member
        LogService::logAdminActivity('create_member', 'Menambah member baru: ' . $member->nama_lengkap, 'members', [
            'member_id' => $member->id,
            'nisn' => $member->nisn,
            'username' => $member->username,
            'nama_lengkap' => $member->nama_lengkap,
            'kelas' => $member->kelas,
            'jurusan' => $member->jurusan
        ]);

        return redirect()->route('admin.members')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function editMember(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function updateMember(Request $request, Member $member)
    {
        $request->validate([
            'nisn' => 'required|unique:members,nisn,' . $member->id,
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|unique:members,username,' . $member->id . '|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:members,email,' . $member->id . '|max:255',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date'
        ]);

        $data = $request->all();
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']);
        }

        // Simpan data lama untuk logging
        $oldData = $member->toArray();

        // Update data member
        $member->update($data);

        // Log aktivitas admin: update member
        LogService::logAdminActivity('update_member', 'Mengupdate member: ' . $member->nama_lengkap, 'members', [
            'member_id' => $member->id,
            'old_data' => $oldData,
            'new_data' => $data
        ]);

        return redirect()->route('admin.members')
            ->with('success', 'Anggota berhasil diperbarui!');
    }

    /**
     * Menghapus member
     * Fungsi: Proses hapus member
     * Validasi: Cek apakah member memiliki transaksi aktif
     * Logging: Mencatat aktivitas delete member
     * Route: DELETE /admin/members/{member}
     */
    public function destroyMember(Member $member)
    {
        // Cek apakah member memiliki transaksi aktif
        $activeTransactions = Transaction::where('member_id', $member->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($activeTransactions > 0) {
            return back()->with('error', 'Member tidak dapat dihapus karena masih memiliki transaksi peminjaman!');
        }

        // Simpan data member untuk logging
        $memberData = $member->toArray();

        // Hapus member
        $member->delete();

        // Log aktivitas admin: hapus member
        LogService::logAdminActivity('delete_member', 'Menghapus member: ' . $member->nama_lengkap, 'members', [
            'deleted_member_data' => $memberData
        ]);

        return redirect()->route('admin.members')
            ->with('success', 'Anggota berhasil dihapus!');
    }

    // Transaction CRUD methods
    public function createTransaction()
    {
        $members = Member::where('status', 'aktif')->get();
        $books = Book::where('status', 'tersedia')->where('stok', '>', 0)->get();
        return view('admin.transactions.create', compact('members', 'books'));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'batas_pengembalian' => 'required|date|after:today'
        ]);

        $book = Book::find($request->book_id);
        
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia!');
        }

        $transaction = Transaction::create([
            'kode_transaksi' => 'TRX' . date('YmdHis') . rand(100, 999),
            'member_id' => $request->member_id,
            'book_id' => $request->book_id,
            'tanggal_pinjam' => now(),
            'batas_pengembalian' => $request->batas_pengembalian,
            'status' => 'dipinjam'
        ]);

        $book->decrement('stok');

        return redirect()->route('admin.transactions')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan!');
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->status !== 'dipinjam') {
            return back()->with('error', 'Buku sudah dikembalikan!');
        }

        $denda = 0;
        if (now()->greaterThan($transaction->batas_pengembalian)) {
            $daysOverdue = now()->diffInDays($transaction->batas_pengembalian);
            $denda = $daysOverdue * 1000;
        }

        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'denda' => $denda
        ]);

        $transaction->book->increment('stok');

        return redirect()->route('admin.transactions')
            ->with('success', 'Buku berhasil dikembalikan!' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda) : ''));
    }
}
