<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\SubOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function checkout(Request $r)
    {
        $items = CartItem::with('product.store')->where('user_id', auth()->id())
            ->whereIn('id', (array) $r->input('items', []))->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Pilih minimal satu item.');
        }

        return view('checkout', [
            'items'    => $items,
            'groups'   => $items->groupBy(fn ($i) => $i->product->store->name),
            'shipping' => config('markethub.shipping'),
        ]);
    }

    public function place(Request $r)
    {
        $d = $r->validate([
            'items'     => 'required|array',
            'recipient' => 'required|max:100',
            'phone'     => 'required|max:20',
            'address'   => 'required|max:500',
            'shipping'  => 'required|in:' . implode(',', array_keys(config('markethub.shipping'))),
            'payment'   => 'required|in:transfer,ewallet,cod',
        ]);

        // Semua harga & stok dihitung ulang di server dalam satu transaksi.
        $order = DB::transaction(function () use ($d) {
            $items = CartItem::where('user_id', auth()->id())->whereIn('id', $d['items'])->get();
            abort_if($items->isEmpty(), 404);

            $rate   = config("markethub.shipping.{$d['shipping']}.price");
            $cod    = $d['payment'] === 'cod';
            $order  = Order::create([
                'user_id' => auth()->id(), 'number' => 'MH' . now()->format('ymd') . strtoupper(Str::random(5)),
                'recipient' => $d['recipient'], 'phone' => $d['phone'], 'address' => $d['address'],
                'shipping_method' => $d['shipping'], 'payment_method' => $d['payment'],
                'payment_status' => $cod ? 'cod' : 'unpaid', 'subtotal' => 0, 'shipping' => 0, 'total' => 0,
            ]);

            $sum = $ship = 0;
            $byStore = $items->groupBy(fn ($i) => Product::find($i->product_id)->store_id);

            foreach ($byStore as $storeId => $group) {
                $sub = $order->subOrders()->create([
                    'store_id' => $storeId, 'shipping' => $rate, 'status' => $cod ? 'processing' : 'unpaid',
                ]);
                $subtotal = 0;

                foreach ($group as $i) {
                    $p = Product::lockForUpdate()->find($i->product_id);
                    if ($p->status !== 'active' || $p->stock < $i->qty) {
                        throw ValidationException::withMessages(['items' => "Stok \"{$p->name}\" tidak mencukupi."]);
                    }
                    $p->decrement('stock', $i->qty);
                    $sub->items()->create(['product_id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'qty' => $i->qty]);
                    $subtotal += $p->price * $i->qty;
                }

                $sub->update([
                    'subtotal'   => $subtotal,
                    'commission' => round($subtotal * config('markethub.commission') / 100),
                ]);
                $sum += $subtotal;
                $ship += $rate;
            }

            CartItem::whereIn('id', $items->pluck('id'))->delete();
            $order->update(['subtotal' => $sum, 'shipping' => $ship, 'total' => $sum + $ship]);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Nomor: ' . $order->number);
    }

    public function index()
    {
        return view('orders.index', ['orders' => Order::where('user_id', auth()->id())->latest()->paginate(10)]);
    }

    public function show(Order $order)
    {
        $this->own($order);

        return view('orders.show', ['order' => $order->load('subOrders.store', 'subOrders.items')]);
    }

    /** Simulasi pembayaran (mode uji). Pada produksi ganti dengan webhook penyedia resmi. */
    public function pay(Order $order)
    {
        $this->own($order);
        abort_unless($order->payment_status === 'unpaid', 422);

        $order->update(['payment_status' => 'paid']);
        $order->subOrders()->where('status', 'unpaid')->update(['status' => 'processing']);

        return back()->with('success', 'Pembayaran (mode uji) berhasil.');
    }

    public function cancel(Order $order)
    {
        $this->own($order);
        abort_unless($order->payment_status === 'unpaid', 422);

        DB::transaction(function () use ($order) {
            foreach ($order->subOrders()->with('items')->get() as $sub) {
                foreach ($sub->items as $it) {
                    Product::where('id', $it->product_id)->increment('stock', $it->qty);
                }
                $sub->update(['status' => 'cancelled']);
            }
        });

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function confirm(SubOrder $sub)
    {
        $this->own($sub->order);
        abort_unless($sub->status === 'shipped', 422);
        $sub->update(['status' => 'done']);

        return back()->with('success', 'Terima kasih! Pesanan selesai.');
    }

    public function review(Request $r, Product $product)
    {
        abort_unless($product->purchasedBy(auth()->id()), 403);
        $d = $r->validate(['rating' => 'required|integer|between:1,5', 'body' => 'nullable|max:1000']);

        Review::updateOrCreate(['user_id' => auth()->id(), 'product_id' => $product->id], $d);

        return back()->with('success', 'Ulasan terkirim.');
    }

    private function own(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
