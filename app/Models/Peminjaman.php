<?php

// app/Models/Peminjaman.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $tabel = 'peminjamans';

    protected $guarded = ['id'];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
