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
        return asset('images/placeholder-umkm.png');
    }
}
