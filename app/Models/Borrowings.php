<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowings extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowingsFactory> */
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'item_id',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    /**
     * Relasi Many-to-One: Peminjaman dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Many-to-One: Peminjaman merujuk pada satu Item
     */
    public function item()
    {
        return $this->belongsTo(item::class);
    }
}
