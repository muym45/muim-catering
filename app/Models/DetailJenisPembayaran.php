<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailJenisPembayaran extends Model
{
    use HasFactory;

    protected $table = 'detail_jenis_pembayarans';
    protected $primaryKey = 'id_detail_jenis';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'id_jenis_pembayaran',
        'no_rek',
        'tempat_bayar',
        'logo',
    ];

    // Relasi ke jenis pembayaran
    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'id_jenis_pembayaran', 'id_jenis_pembayaran');
    }
}