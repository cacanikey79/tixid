<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'genre',
        'duration',
        'director',
        'age_rating',
        'description',
        'poster',
        'actived'
    ];

    protected $casts = [
        'actived' => 'boolean',
    ];

    /**
     * Boot method untuk menghapus poster saat forceDelete
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($movie) {
            // Hanya hapus file poster jika benar-benar dihapus permanen
            if ($movie->isForceDeleting() && $movie->poster) {
                if (Storage::disk('public')->exists($movie->poster)) {
                    Storage::disk('public')->delete($movie->poster);
                }
            }
        });
    }

    /**
     * Relasi dengan jadwal film
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Akses URL poster dengan fallback default
     */
    public function getPosterUrlAttribute()
    {
        if ($this->poster && Storage::disk('public')->exists($this->poster)) {
            return asset('storage/' . $this->poster);
        }
        return asset('images/default-poster.png'); // fallback jika poster tidak ada
    }
}
