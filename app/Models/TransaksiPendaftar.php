<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPendaftar extends Model
{
    protected $table = 'transaksi_pendaftar';

    protected $guarded = [];

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan');
    }
}
