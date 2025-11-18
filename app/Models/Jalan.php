<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Asset;

class Jalan extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'name',
        'alamat',
        'foto_jalan',
        'panjang',
        'coordinates',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
