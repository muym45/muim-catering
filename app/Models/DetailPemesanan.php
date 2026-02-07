<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pemesanans';
    protected $primaryKey = 'id_detail';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'id_pemesanan',
        'id_paket',
        'jumlah_paket', // ✅ CRITICAL: Harus ada di fillable
    ];

    protected $casts = [
        'jumlah_paket' => 'integer',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket');
    }
}