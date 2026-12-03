<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['featured' => 'boolean']; }

    public function store() { return $this->belongsTo(Store::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    /** Produk yang tampil di publik: aktif dan tokonya disetujui. */
    public function scopeListing($q)
    {
        return $q->where('status', 'active')
            ->whereHas('store', fn ($s) => $s->where('status', 'approved'))
            ->with('store')
            ->withAvg('reviews as rating', 'rating');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /** Apakah pembeli sudah menerima produk ini (syarat memberi ulasan). */
    public function purchasedBy(int $userId): bool
    {
        return OrderItem::where('product_id', $this->id)
            ->whereHas('subOrder', fn ($s) => $s->where('status', 'done')
                ->whereHas('order', fn ($o) => $o->where('user_id', $userId)))
            ->exists();
    }
}
