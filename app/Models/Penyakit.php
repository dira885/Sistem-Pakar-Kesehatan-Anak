<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    protected $fillable = ['kode', 'nama', 'solusi', 'serius'];
}
