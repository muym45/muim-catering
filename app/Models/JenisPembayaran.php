<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPembayaran extends Model
{
    use HasFactory;

    protected $table = 'jenis_pembayarans';
    protected $primaryKey = 'id_jenis_pembayaran';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'metode_pembayaran',
    ];

    public function detailJenisPembayarans()
    {
        return $this->hasMany(DetailJenisPembayaran::class, 'id_jenis_pembayaran', 'id_jenis_pembayaran');
    }
}