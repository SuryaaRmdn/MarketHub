<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product.store')->where('user_id', auth()->id())->get();

        return view('cart', ['groups' => $items->groupBy(fn ($i) => $i->product->store->name)]);
    }

    public function add(Request $r, Product $product)
    {
        $r->validate(['qty' => 'required|integer|min:1']);
        abort_unless($product->status === 'active', 404);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $item = CartItem::firstOrNew(['user_id' => auth()->id(), 'product_id' => $product->id]);
        $item->qty = min($product->stock, ($item->qty ?? 0) + $r->qty);
        $item->save();

        return $r->has('buy')
            ? redirect()->route('checkout', ['items' => [$item->id]])
            : back()->with('success', 'Produk masuk keranjang.');
    }

    public function update(Request $r, CartItem $item)
    {
        $this->own($item);
        $r->validate(['qty' => 'required|integer|min:1']);
        $item->update(['qty' => min($item->product->stock, $r->qty)]);

        return back();
    }

    public function destroy(CartItem $item)
    {
        $this->own($item);
        $item->delete();

        return back()->with('success', 'Item dihapus.');
    }

    private function own(CartItem $item): void
    {
        abort_unless($item->user_id === auth()->id(), 403);
    }
}
