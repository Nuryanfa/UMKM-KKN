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
        return asset('images/placeholder-gallery.png');
    }
}
