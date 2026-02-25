<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create($transactionId)
    {
        $transaction = Transaction::with(['book', 'member'])
            ->where('member_id', auth('member')->id())
            ->findOrFail($transactionId);

        if (!$transaction->isOverdue()) {
            return redirect()->back()->with('error', 'Transaksi ini tidak terlambat, tidak memiliki denda.');
        }

        if ($transaction->hasPendingPayment()) {
            return redirect()->back()->with('error', 'Pembayaran untuk transaksi ini sedang diproses.');
        }

        if ($transaction->canBeReturned()) {
            return redirect()->back()->with('error', 'Denda untuk transaksi ini telah dibayar.');
        }

        return view('member.payments.create', compact('transaction'));
    }

    public function store(Request $request, $transactionId)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:transfer,tunai,e-wallet',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $transaction = Transaction::with(['book', 'member'])
            ->where('member_id', auth('member')->id())
            ->findOrFail($transactionId);

        if (!$transaction->isOverdue()) {
            return redirect()->back()->with('error', 'Transaksi ini tidak terlambat, tidak memiliki denda.');
        }

        if ($transaction->hasPendingPayment()) {
            return redirect()->back()->with('error', 'Pembayaran untuk transaksi ini sedang diproses.');
        }

        // Upload bukti pembayaran
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = 'payment_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/payments', $filename);
        }

        $payment = Payment::create([
            'kode_pembayaran' => 'PAY' . time() . rand(100, 999),
            'transaction_id' => $transaction->id,
            'member_id' => auth('member')->id(),
            'jumlah' => $transaction->calculateDenda(),
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $filename,
            'status' => 'pending',
            'keterangan' => $request->keterangan,
            'tanggal_pembayaran' => now()
        ]);

        // Update transaction status
        $transaction->update([
            'status' => 'terlambat',
            'keterangan' => 'Menunggu persetujuan pembayaran denda'
        ]);

        return redirect()->route('member.payments.index')
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu persetujuan admin.');
    }

    public function index()
    {
        $payments = Payment::with(['transaction.book', 'transaction.member'])
            ->where('member_id', auth('member')->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('member.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['transaction.book', 'transaction.member', 'approvedBy'])
            ->where('member_id', auth('member')->id())
            ->findOrFail($id);

        return view('member.payments.show', compact('payment'));
    }
}
