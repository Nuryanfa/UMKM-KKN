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
        'kisah_usaha',
        'telepon',
        'whatsapp',
        'alamat',
        'foto_umkm',
        'maps_embed',
        'status',
        'is_verified',
        'tahun_berdiri',
        'jam_operasional',
    ];

    protected function casts(): array
    {
        return [
            'status'      => 'string',
            'is_verified' => 'boolean',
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
     * Generate URL QR Code untuk profil UMKM ini (menggunakan api.qrserver.com gratis).
     */
    public function getQrCodeUrl(): string
    {
        $url = urlencode(route('umkms.show', $this->slug));
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$url}&format=png&color=1F4D2C&bgcolor=FFFFFF";
    }

    /**
     * Return foto UMKM atau placeholder jika tidak ada.
     */
    public function getFotoUrl(): string
    {
        if ($this->foto_umkm && file_exists(storage_path("app/public/{$this->foto_umkm}"))) {
            return asset("storage/{$this->foto_umkm}");
        }
        $umkmImages = [
            'https://images.unsplash.com/photo-1604999333679-b86d54738315?w=800&h=500&fit=crop&q=80',
            'https://images.unsplash.com/photo-1578916171728-46686eac8d58?w=800&h=500&fit=crop&q=80',
            'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&h=500&fit=crop&q=80',
        ];
        return $umkmImages[$this->id % count($umkmImages)];
    }
}
