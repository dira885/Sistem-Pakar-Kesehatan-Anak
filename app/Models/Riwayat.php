<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gejala_dipilih' => 'array',
    ];

    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
