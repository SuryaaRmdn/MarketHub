<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SubOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    private function store() { return auth()->user()->store; }

    private function ownProduct(Product $p): void
    {
        abort_unless($p->store_id === $this->store()->id, 403);
    }

    public function dashboard()
    {
        $store = $this->store();
        $done  = SubOrder::where('store_id', $store->id)->where('status', 'done');

        return view('seller.dashboard', [
            'store'      => $store,
            'active'     => $store->products()->where('status', 'active')->count(),
            'low'        => $store->products()->where('status', 'active')->where('stock', '<=', 5)->get(),
            'newOrders'  => SubOrder::where('store_id', $store->id)->where('status', 'processing')->count(),
            'gross'      => (clone $done)->sum('subtotal'),
            'commission' => (clone $done)->sum('commission'),
        ]);
    }

    public function products(Request $r)
    {
        $products = $this->store()->products()->with('category')
            ->when($r->q, fn ($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(10)->withQueryString();

        return view('seller.products', compact('products'));
    }

    public function create()
    {
        return view('seller.product_form', ['product' => new Product, 'categories' => Category::all()]);
    }

    public function edit(Product $product)
    {
        $this->ownProduct($product);

        return view('seller.product_form', ['product' => $product, 'categories' => Category::all()]);
    }

    public function save(Request $r, ?Product $product = null)
    {
        $store = $this->store();
        abort_unless($store->status === 'approved', 403, 'Toko belum disetujui admin.');

        if ($product) {
            $this->ownProduct($product);
        }

        $d = $r->validate([
            'name'        => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|max:3000',
            'price'       => 'required|integer|min:100',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($r->hasFile('image')) {
            if ($product?->image) {
                Storage::disk('public')->delete($product->image);
            }
            $d['image'] = $r->file('image')->store('products', 'public');
        }

        if ($product) {
            $product->update($d);
        } else {
            Product::create($d + [
                'store_id' => $store->id,
                'slug'     => Str::slug($d['name']) . '-' . Str::lower(Str::random(5)),
                'status'   => 'pending', // menunggu moderasi admin
            ]);
        }

        return redirect()->route('seller.products')->with('success', 'Produk disimpan.');
    }

    public function toggle(Product $product)
    {
        $this->ownProduct($product);
        abort_unless(in_array($product->status, ['active', 'inactive']), 422);
        $product->update(['status' => $product->status === 'active' ? 'inactive' : 'active']);

        return back();
    }

    public function destroy(Product $product)
    {
        $this->ownProduct($product);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete(); // riwayat pesanan tetap aman (product_id jadi null)

        return back()->with('success', 'Produk dihapus.');
    }

    public function orders(Request $r)
    {
        $subs = SubOrder::with('order', 'items')->where('store_id', $this->store()->id)
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(10)->withQueryString();

        return view('seller.orders', compact('subs'));
    }

    public function ship(Request $r, SubOrder $sub)
    {
        abort_unless($sub->store_id === $this->store()->id, 403);
        abort_unless($sub->status === 'processing', 422, 'Pesanan belum dibayar atau sudah dikirim.');
        $d = $r->validate(['tracking_no' => 'required|max:60']);

        $sub->update($d + ['status' => 'shipped']);

        return back()->with('success', 'Pesanan ditandai dikirim.');
    }
}
