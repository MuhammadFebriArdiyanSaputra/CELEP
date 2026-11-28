<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'sub_bab',
        'judul',
        'konten_html',
        'video_url',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Scope: hanya konten aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
