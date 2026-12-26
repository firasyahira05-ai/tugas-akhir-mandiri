<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';
    protected $guarded = [];
    protected $casts = ['bahan' => 'array', 'langkah' => 'array'];

    public function getFotoUrlAttribute()
    {
        if (!$this->foto) return null;
        if (str_starts_with($this->foto, 'http')) return $this->foto;
        if (str_starts_with($this->foto, 'uploads/')) return asset($this->foto);

        return 'https://commons.wikimedia.org/wiki/Special:FilePath/'.rawurlencode($this->foto).'?width=800';
    }
}
