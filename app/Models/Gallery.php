<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'keterangan',
        'foto',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan'    => 'integer',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function getFotoUrl(): string
    {
        if ($this->foto && file_exists(storage_path("app/public/{$this->foto}"))) {
            return asset("storage/{$this->foto}");
        }
        // Real village/activity photos from Unsplash
        $galleryImages = [
            'https://images.unsplash.com/photo-1518544837583-1627c2443a99?w=800&h=600&fit=crop&q=80', // Bali temple
            'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop&q=80', // Rice terrace
            'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&h=600&fit=crop&q=80', // Market
        ];
        return $galleryImages[$this->id % count($galleryImages)];
    }
}
