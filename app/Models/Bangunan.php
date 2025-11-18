<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bangunan extends Model
{
    protected $fillable = [
        'asset_id',
        'name',
        'alamat_bangunan',
        'foto_aset',
        'latitude',
        'longitude',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
