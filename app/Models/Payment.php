<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'kode_pembayaran',
        'transaction_id',
        'member_id',
        'jumlah',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
        'keterangan',
        'tanggal_pembayaran',
        'tanggal_approve',
        'approved_by',
        'catatan_admin'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_pembayaran' => 'datetime',
        'tanggal_approve' => 'datetime'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    public function getBuktiPembayaranUrlAttribute()
    {
        if ($this->bukti_pembayaran) {
            // Use custom route for better reliability
            return url('/test-payment-proof/' . $this->bukti_pembayaran);
        }
        
        return null;
    }

    public function approve($adminId, $catatan = null)
    {
        $this->update([
            'status' => 'approved',
            'tanggal_approve' => now(),
            'approved_by' => $adminId,
            'catatan_admin' => $catatan
        ]);

        // Update transaction status to allow return
        $this->transaction->update([
            'status' => 'dipinjam', // Reset to dipinjam so member can return
            'keterangan' => 'Denda telah dibayar, buku dapat dikembalikan'
        ]);
    }

    public function reject($adminId, $catatan)
    {
        $this->update([
            'status' => 'rejected',
            'tanggal_approve' => now(),
            'approved_by' => $adminId,
            'catatan_admin' => $catatan
        ]);
    }
}
