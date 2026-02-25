<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\Member;
use App\Models\Payment;
use App\Exports\TransactionsExport;
use App\Exports\BooksExport;
use App\Exports\MembersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function transactions()
    {
        return view('admin.reports.transactions');
    }

    public function previewTransactions(Request $request)
    {
        $query = Transaction::with(['member', 'book']);

        if ($request->start_date) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('tanggal_pinjam', 'desc')->limit(50)->get();

        $data = $transactions->map(function($transaction) {
            return [
                'kode_transaksi' => $transaction->kode_transaksi,
                'member_nama' => $transaction->member->nama_lengkap ?? 'Member Dihapus',
                'book_judul' => $transaction->book->judul ?? 'Buku Dihapus',
                'tanggal_pinjam' => $transaction->tanggal_pinjam->format('d/m/Y'),
                'batas_pengembalian' => $transaction->batas_pengembalian->format('d/m/Y'),
                'status' => ucfirst($transaction->status),
                'status_color' => $transaction->status == 'dipinjam' ? 'warning' : 
                               ($transaction->status == 'dikembalikan' ? 'success' : 'danger'),
                'denda' => $transaction->denda
            ];
        });

        return response()->json($data);
    }

    public function books()
    {
        return view('admin.reports.books');
    }

    public function previewBooks(Request $request)
    {
        $query = Book::query();

        if ($request->category) {
            $query->where('kategori', $request->category);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $books = $query->orderBy('judul')->limit(50)->get();

        $data = $books->map(function($book) {
            return [
                'kode_buku' => $book->kode_buku,
                'judul' => $book->judul,
                'pengarang' => $book->pengarang,
                'kategori' => $book->kategori,
                'stok' => $book->stok,
                'status' => ucfirst($book->status),
                'status_color' => $book->status == 'tersedia' ? 'success' : 
                               ($book->status == 'dipinjam' ? 'warning' : 'danger')
            ];
        });

        return response()->json($data);
    }

    public function members()
    {
        return view('admin.reports.members');
    }

    public function previewMembers(Request $request)
    {
        $query = Member::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->kelas) {
            $query->where('kelas', $request->kelas);
        }

        $members = $query->orderBy('nama_lengkap')->limit(50)->get();

        $data = $members->map(function($member) {
            return [
                'nisn' => $member->nisn,
                'nama_lengkap' => $member->nama_lengkap,
                'kelas' => $member->kelas,
                'jurusan' => $member->jurusan,
                'no_telepon' => $member->no_telepon,
                'status' => ucfirst($member->status),
                'status_color' => $member->status == 'aktif' ? 'success' : 'danger'
            ];
        });

        return response()->json($data);
    }

    public function exportTransactionsExcel(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;

        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new TransactionsExport($startDate, $endDate, $status), $filename);
    }

    public function exportTransactionsPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;

        $query = Transaction::with(['member', 'book']);

        if ($startDate) {
            $query->whereDate('tanggal_pinjam', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal_pinjam', '<=', $endDate);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $transactions = $query->orderBy('tanggal_pinjam', 'desc')->get();

        $pdf = Pdf::loadView('admin.reports.pdf.transactions', compact('transactions', 'startDate', 'endDate', 'status'));
        
        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportBooksExcel(Request $request)
    {
        $category = $request->category;
        $status = $request->status;

        $filename = 'laporan-buku-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new BooksExport($category, $status), $filename);
    }

    public function exportBooksPdf(Request $request)
    {
        $category = $request->category;
        $status = $request->status;

        $query = Book::query();

        if ($category) {
            $query->where('kategori', $category);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $books = $query->orderBy('judul')->get();

        $pdf = Pdf::loadView('admin.reports.pdf.books', compact('books', 'category', 'status'));
        
        $filename = 'laporan-buku-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportMembersExcel(Request $request)
    {
        $status = $request->status;
        $kelas = $request->kelas;

        $filename = 'laporan-anggota-' . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new MembersExport($status, $kelas), $filename);
    }

    public function exportMembersPdf(Request $request)
    {
        $status = $request->status;
        $kelas = $request->kelas;

        $query = Member::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $members = $query->orderBy('nama_lengkap')->get();

        $pdf = Pdf::loadView('admin.reports.pdf.members', compact('members', 'status', 'kelas'));
        
        $filename = 'laporan-anggota-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function getStatistics()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('status', 'tersedia')->where('stok', '>', 0)->count(),
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'aktif')->count(),
            'total_transactions' => Transaction::count(),
            'active_transactions' => Transaction::where('status', 'dipinjam')->count(),
            'overdue_transactions' => Transaction::where('status', 'dipinjam')
                ->where('batas_pengembalian', '<', now())->count(),
            'total_fines_collected' => Transaction::where('denda', '>', 0)->sum('denda'),
            'total_payments' => Payment::where('status', 'approved')->sum('jumlah'),
        ];

        return response()->json($stats);
    }
}
