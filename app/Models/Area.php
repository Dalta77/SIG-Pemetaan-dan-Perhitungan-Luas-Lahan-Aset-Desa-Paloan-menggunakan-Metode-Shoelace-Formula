<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = [
        'asset_id',
        'name',
        'alamat',
        'foto_aset',
        'coordinates',
        'luas',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
