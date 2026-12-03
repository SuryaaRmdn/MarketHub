<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\SubOrder;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $done = SubOrder::where('status', 'done');

        return view('admin.dashboard', [
            'users'      => User::where('role', 'buyer')->count(),
            'stores'     => Store::where('status', 'approved')->count(),
            'pending'    => Store::where('status', 'pending')->count() + Product::where('status', 'pending')->count(),
            'products'   => Product::count(),
            'orders'     => Order::count(),
            'gross'      => (clone $done)->sum('subtotal'),
            'commission' => (clone $done)->sum('commission'),
            'latest'     => Order::with('user')->latest()->take(8)->get(),
        ]);
    }

    public function stores()
    {
        return view('admin.stores', ['stores' => Store::with('user')->latest()->paginate(15)]);
    }

    public function storeStatus(Request $r, Store $store)
    {
        $d = $r->validate(['status' => 'required|in:approved,rejected', 'reject_reason' => 'required_if:status,rejected|nullable|max:255']);
        $store->update($d);

        return back()->with('success', 'Status toko diperbarui.');
    }

    public function products(Request $r)
    {
        $products = Product::with('store', 'category')
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.products', compact('products'));
    }

    public function productStatus(Request $r, Product $product)
    {
        $product->update($r->validate(['status' => 'required|in:active,rejected,inactive']));

        return back()->with('success', 'Status produk diperbarui.');
    }

    public function featured(Product $product)
    {
        $product->update(['featured' => ! $product->featured]);

        return back();
    }

    public function categories()
    {
        return view('admin.categories', ['categories' => Category::withCount('products')->get()]);
    }

    public function categoryStore(Request $r)
    {
        Category::create($r->validate(['name' => 'required|max:80']));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function categoryDestroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    public function orders()
    {
        return view('admin.orders', ['orders' => Order::with('user', 'subOrders.store')->latest()->paginate(15)]);
    }
}
