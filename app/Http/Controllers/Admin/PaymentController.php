<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['transaction.book', 'transaction.member', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['transaction.book', 'transaction.member', 'approvedBy'])
            ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:255'
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return redirect()->back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        // Update payment status
        $payment->update([
            'status' => 'approved',
            'tanggal_approve' => now(),
            'approved_by' => auth('admin')->id(),
            'catatan_admin' => $request->catatan_admin
        ]);

        // Auto-return the book
        $transaction = $payment->transaction;
        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'denda' => $payment->jumlah, // Set the denda amount
            'keterangan' => 'Denda telah dibayar dan disetujui, buku dikembalikan otomatis'
        ]);

        // Update book stock
        $book = $transaction->book;
        $book->increment('stok');
        if ($book->stok > 0) {
            $book->update(['status' => 'tersedia']);
        }

        // Log activity
        \App\Models\ActivityLog::create([
            'log_type' => 'transaction',
            'activity' => 'payment_approved_auto_return',
            'description' => "Pembayaran {$payment->kode_pembayaran} disetujui dan buku {$book->judul} dikembalikan otomatis",
            'module' => 'payments',
            'performed_by_type' => 'admin',
            'performed_by_id' => auth('admin')->id(),
            'target_type' => 'transaction',
            'target_id' => $transaction->id
        ]);

        return redirect()->back()->with('success', 'Pembayaran disetujui dan buku dikembalikan otomatis!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:255'
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return redirect()->back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $payment->reject(auth('admin')->id(), $request->catatan_admin);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran ditolak. Siswa perlu mengupload ulang bukti pembayaran.');
    }

    public function pending()
    {
        $payments = Payment::with(['transaction.book', 'transaction.member'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.payments.pending', compact('payments'));
    }

    public function approved()
    {
        $payments = Payment::with(['transaction.book', 'transaction.member', 'approvedBy'])
            ->where('status', 'approved')
            ->orderBy('tanggal_approve', 'desc')
            ->paginate(10);

        return view('admin.payments.approved', compact('payments'));
    }

    public function rejected()
    {
        $payments = Payment::with(['transaction.book', 'transaction.member', 'approvedBy'])
            ->where('status', 'rejected')
            ->orderBy('tanggal_approve', 'desc')
            ->paginate(10);

        return view('admin.payments.rejected', compact('payments'));
    }
}
