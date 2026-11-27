<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'transaksi_id',
        'layanan_id',
        'jumlah',
        'subtotal',
    ];

    public function Transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function Layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
