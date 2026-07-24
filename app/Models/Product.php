<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'umkm_id',
        'category_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'satuan',
        'stok_status',
        'foto_produk',
        'is_featured',
        'is_active',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'harga'       => 'decimal:0',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
            'urutan'      => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('urutan');
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where('nama_produk', 'like', "%{$keyword}%");
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Format harga ke Rupiah atau tampilkan "Hubungi Kami".
     */
    public function getHargaFormatted(): string
    {
        if (is_null($this->harga)) {
            return 'Hubungi Kami';
        }
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Return foto produk atau placeholder jika tidak ada.
     */
    public function getFotoUrl(): string
    {
        if ($this->foto_produk && file_exists(storage_path("app/public/{$this->foto_produk}"))) {
            return asset("storage/{$this->foto_produk}");
        }
        return asset('images/placeholder-product.png');
    }

    /**
     * Generate URL pesan via WhatsApp dengan info produk ini.
     */
    public function whatsappOrderUrl(): string
    {
        if (! $this->umkm) {
            return '#';
        }
        $pesan = "Halo, saya tertarik dengan produk *{$this->nama_produk}*";
        if (! is_null($this->harga)) {
            $pesan .= " (Harga: {$this->getHargaFormatted()})";
        }
        $pesan .= ". Apakah masih tersedia?";
        return $this->umkm->whatsappUrl($pesan);
    }
}
