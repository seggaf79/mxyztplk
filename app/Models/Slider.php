<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $table = 'sliders';

    protected $appends = [
        'gambar_url',
    ];

    protected $fillable = [
        'judul',
        'subjudul',
        'deskripsi',
        'gambar',
        'url_tujuan',
        'teks_tombol',
        'posisi_teks',
        'status',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'status' => 'string',
        'posisi_teks' => 'string',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        $path = ltrim($this->gambar, '/');
        if (! str_starts_with($path, 'storage/')) {
            $path = 'storage/' . $path;
        }

        return asset($path);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif')->orderBy('urutan');
    }
}
