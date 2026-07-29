<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'path',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function getUrl(): string
    {
        if (file_exists(storage_path("app/public/{$this->path}"))) {
            return asset("storage/{$this->path}");
        }
        return 'https://images.unsplash.com/photo-1608500218890-b77e59fb9ddf?w=600&h=400&fit=crop&q=80';
    }
}
