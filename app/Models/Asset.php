<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'status',
        'created_by',
    ];

   // User pembuat asset
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'asset_id');
    }

    // Detail area (jika kategori = 'area')
    public function area()
    {
        return $this->hasOne(Area::class, 'asset_id');
    }

    // Detail bangunan (jika kategori = 'bangunan')
    public function bangunan()
    {
        return $this->hasOne(Bangunan::class, 'asset_id');
    }

    public function jalan()
    {
        return $this->hasOne(Jalan::class, 'asset_id');
    }
}
