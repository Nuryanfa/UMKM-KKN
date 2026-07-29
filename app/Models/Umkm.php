<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Umkm extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'umkms';

    protected $fillable = [
        'user_id',
        'category_id',
        'nama_umkm',
        'slug',
        'pemilik',
        'deskripsi',
        'telepon',
        'whatsapp',
        'alamat',
        'foto_umkm',
        'maps_embed',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Generate URL WhatsApp dengan pesan default.
     */
    public function whatsappUrl(string $pesan = ''): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        $pesanEncoded = urlencode($pesan ?: "Halo, saya ingin mengetahui informasi lebih lanjut tentang UMKM {$this->nama_umkm}.");
        return "https://wa.me/{$nomor}?text={$pesanEncoded}";
    }

    /**
     * Return foto UMKM atau placeholder jika tidak ada.
     */
    public function getFotoUrl(): string
    {
        if ($this->foto_umkm && file_exists(storage_path("app/public/{$this->foto_umkm}"))) {
            return asset("storage/{$this->foto_umkm}");
        }
        // Real UMKM/market photos from Unsplash
        $umkmImages = [
            'https://images.unsplash.com/photo-1604999333679-b86d54738315?w=800&h=500&fit=crop&q=80', // People
            'https://images.unsplash.com/photo-1578916171728-46686eac8d58?w=800&h=500&fit=crop&q=80', // Market stall
            'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&h=500&fit=crop&q=80', // Vendor
        ];
        return $umkmImages[$this->id % count($umkmImages)];
    }
}
