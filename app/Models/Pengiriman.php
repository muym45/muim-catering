<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'pengirimans';
    protected $primaryKey = 'id_pengiriman';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'tgl_kirim',
        'tgl_liba',
        'status_kirim',
        'bukti_foto',
        'id_pesan',
        'id_user',
    ];

    protected $casts = [
        'tgl_kirim' => 'datetime',
        'tgl_liba' => 'datetime',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pesan', 'id_pemesanan');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'id_user')->withDefault([
            'name' => 'Kurir Tidak Ditemukan',
            'email' => 'N/A',
        ]);
    }
}