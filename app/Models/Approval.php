<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Jika mau mengaktifkan soft delete, buka komentar di bawah
// use Illuminate\Database\Eloquent\SoftDeletes;

class Approval extends Model
{
    use HasFactory;

    protected $table = 'approvals';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'asset_id',
        'submitted_by',
        'approved_by',
        'status',
        'notes',
    ];

    /**
     * Casting format untuk kolom tanggal
     */
    protected $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Relasi ke model Asset
     */
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
