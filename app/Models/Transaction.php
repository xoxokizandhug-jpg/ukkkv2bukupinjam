<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'member_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'batas_pengembalian',
        'status',
        'denda',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'batas_pengembalian' => 'date',
        'denda' => 'integer'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class)->withDefault([
            'nama_lengkap' => 'Member Dihapus'
        ]);
    }

    public function book()
    {
        return $this->belongsTo(Book::class)->withDefault([
            'judul' => 'Buku Dihapus'
        ]);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isOverdue()
    {
        return $this->status === 'dipinjam' && now()->isAfter($this->batas_pengembalian);
    }

    public function calculateDenda()
    {
        if ($this->status === 'dikembalikan' || !$this->isOverdue()) {
            return 0;
        }

        $daysLate = abs(now()->diffInDays($this->batas_pengembalian));
        return $daysLate * 1000; // 1000 per hari
    }

    public function calculateFine()
    {
        return $this->calculateDenda();
    }

    public function hasUnpaidDenda()
    {
        return $this->denda > 0 && $this->payments()->where('status', '!=', 'approved')->count() === 0;
    }

    public function hasPendingPayment()
    {
        return $this->payments()->where('status', 'pending')->exists();
    }

    public function canBeReturned()
    {
        // Can be returned if not overdue or if payment has been approved
        if (!$this->isOverdue()) {
            return true;
        }

        $approvedPayment = $this->payments()->where('status', 'approved')->first();
        return $approvedPayment !== null;
    }

    public function getStatusWithPayment()
    {
        if ($this->status === 'dikembalikan') {
            return 'dikembalikan';
        }

        if ($this->isOverdue() && !$this->canBeReturned()) {
            return 'menunggu_pembayaran';
        }

        if ($this->hasPendingPayment()) {
            return 'pembayaran_diproses';
        }

        return $this->status;
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status !== 'dipinjam') {
            return 0;
        }
        
        $today = now()->startOfDay();
        $dueDate = $this->batas_pengembalian->startOfDay();
        
        if ($this->isOverdue()) {
            return -abs($today->diffInDays($dueDate)); // Negative untuk terlambat
        }
        
        return $today->diffInDays($dueDate); // Positive untuk tersisa
    }

    public function getDaysRemainingTextAttribute()
    {
        $days = $this->days_remaining;
        
        if ($days === 0) {
            return 'Hari ini';
        } elseif ($days > 0) {
            return $days . ' hari lagi';
        } else {
            return abs($days) . ' hari terlambat';
        }
    }
}
