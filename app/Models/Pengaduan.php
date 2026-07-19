<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [

        'nomor_pengaduan',

        'nik',

        'nama',

        'email',

        'no_hp',

        'kategori',

        'judul',

        'isi_pengaduan',

        'foto',

        'status'

    ];
}