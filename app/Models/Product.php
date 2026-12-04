<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'category_id',
        'region_id',
        'name',
        'description',
        'price',
        'stock',
        'weight_gram',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'weight_gram' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope FR-04, FR-07, FR-11: hanya produk aktif dari toko verified dan pemilik aktif.
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('products.is_active', true)
            ->whereHas('store', function (Builder $s) {
                $s->where('status', 'verified')
                    ->whereHas('user', fn (Builder $u) => $u->where('is_active', true));
            });
    }

    public function isAvailable(int $qty = 1): bool
    {
        return $this->is_active
            && $this->stock >= $qty
            && $this->store?->isVerified()
            && ($this->store?->user?->is_active ?? false);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderByDesc('is_primary')->orderBy('id');
    }

    public function primaryImageUrl(): string
    {
        $img = $this->relationLoaded('primaryImage') ? $this->primaryImage : $this->primaryImage()->first();
        if ($img && $img->path) {
            return asset('storage/' . ltrim($img->path, '/'));
        }
        return asset('images/placeholder-kriya.svg');
    }
}
