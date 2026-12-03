<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        return view('shop.home', [
            'categories' => Category::all(),
            'featured'   => Product::listing()->where('featured', true)->latest()->take(8)->get(),
            'latest'     => Product::listing()->latest()->take(8)->get(),
            'stores'     => Store::where('status', 'approved')->latest()->take(4)->get(),
        ]);
    }

    public function catalog(Request $r)
    {
        $products = Product::listing()
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$v%")
                ->orWhereHas('store', fn ($s) => $s->where('name', 'like', "%$v%"))))
            ->when($r->category, fn ($q, $v) => $q->where('category_id', $v))
            ->when($r->store, fn ($q, $v) => $q->where('store_id', $v))
            ->when($r->min, fn ($q, $v) => $q->where('price', '>=', (int) $v))
            ->when($r->max, fn ($q, $v) => $q->where('price', '<=', (int) $v))
            ->when($r->stock, fn ($q) => $q->where('stock', '>', 0))
            ->when($r->rating, fn ($q, $v) => $q->having('rating', '>=', (int) $v));

        match ($r->sort) {
            'cheap'     => $products->orderBy('price'),
            'expensive' => $products->orderByDesc('price'),
            'rating'    => $products->orderByDesc('rating'),
            default     => $products->latest(),
        };

        return view('shop.catalog', [
            'products'   => $products->paginate(12)->withQueryString(),
            'categories' => Category::all(),
            'store'      => $r->store ? Store::find($r->store) : null,
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->status === 'active' && $product->store->status === 'approved', 404);

        $product->load('store', 'category', 'reviews.user');
        $uid = auth()->id();

        return view('shop.product', [
            'product'   => $product,
            'related'   => Product::listing()->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)->take(4)->get(),
            'canReview' => $uid && ! $product->reviews->contains('user_id', $uid) && $product->purchasedBy($uid),
        ]);
    }
}
