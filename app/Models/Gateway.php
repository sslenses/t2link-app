<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{
    use HasFactory;

    /**
     * Daftar atribut yang diizinkan untuk diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'name',
        'description',
        'icon',
        'link',
    ];
}
