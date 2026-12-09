<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Masyarakat extends Model
{
    use HasFactory;

    protected $table = 'masyarakats';

    protected $fillable = [
        'nik',
        'nama',
        'telp',
        'email',
        'alamat',
    ];
}
