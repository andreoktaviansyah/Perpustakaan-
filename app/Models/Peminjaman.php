<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamen';

    protected $fillable = [
        'user_id',
        'buku_id',
        'jumlah',
        'tanggal_pinjam',
        'deadline',
        'tanggal_pengembalian',
        'status',
        'denda',
        'is_notified',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'deadline' => 'date',
        'tanggal_pengembalian' => 'date',
        'denda' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
