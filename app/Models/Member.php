<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'username',
        'password',
        'jenis_kelamin',
        'kelas',
        'jurusan',
        'no_telepon',
        'email',
        'alamat',
        'status',
        'tanggal_lahir',
        'photo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'status' => 'string',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function activeLoans()
    {
        return $this->transactions()->where('status', 'dipinjam');
    }

    public function isActive()
    {
        return $this->status === 'aktif';
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/photos/' . $this->photo);
        }
        return asset('assets/img/user.jpg');
    }
}
