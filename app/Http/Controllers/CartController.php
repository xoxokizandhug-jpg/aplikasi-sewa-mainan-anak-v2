<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Toy;
use App\Models\RentalPackage;
use App\Models\Transaction;
use App\Models\ActivityLog;
use App\Notifications\StockOutNotification;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $cart->items()->with(['toy', 'rentalPackage'])->get();
        return view('cart.index', compact('cart', 'items'));
    }

    public function addToy(Toy $toy)
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $item = $cart->items()->where('toy_id', $toy->id)->first();
        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'toy_id' => $toy->id,
                'quantity' => 1,
            ]);
        }
        return back()->with('success', 'Mainan ditambahkan ke keranjang.');
    }

    public function addPackage(RentalPackage $package)
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $item = $cart->items()->where('rental_package_id', $package->id)->first();
        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'rental_package_id' => $package->id,
                'quantity' => 1,
            ]);
        }
        return back()->with('success', 'Paket ditambahkan ke keranjang.');
    }

    public function removeItem(CartItem $item)
    {
        $this->authorizeItem($item);
        $item->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $cart->items()->delete();
        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $cart->items()->with(['toy', 'rentalPackage.toys'])->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        // Validate stock
        foreach ($items as $item) {
            if ($item->toy) {
                if ($item->toy->stok < $item->quantity) {
                    return back()->with('error', "Stok tidak cukup untuk {$item->toy->nama}.");
                }
            } elseif ($item->rentalPackage) {
                foreach ($item->rentalPackage->toys as $pkgToy) {
                    $needed = $pkgToy->pivot->quantity * $item->quantity;
                    if ($pkgToy->stok < $needed) {
                        return back()->with('error', "Stok tidak cukup untuk paket {$item->rentalPackage->name} (item {$pkgToy->nama}).");
                    }
                }
            }
        }

        $today = Carbon::today();
        $defaultToyDurationDays = 3;
        // Create order
        $total = 0;
        $order = Order::create([
            'user_id' => Auth::id(),
            'start_date' => $today,
            'end_date' => $today,
            'total_price' => 0,
            'status' => 'Pending',
        ]);

        $maxEnd = $today;
        foreach ($items as $item) {
            if ($item->toy) {
                $price = $item->toy->harga_sewa * $item->quantity;
                $total += $price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'toy_id' => $item->toy->id,
                    'quantity' => $item->quantity,
                    'price' => $item->toy->harga_sewa,
                ]);
                // Decrement stock and create transactions per quantity
                $item->toy->decrement('stok', $item->quantity);
                if ($item->toy->stok <= 0) {
                    $this->notifyAdminsStockOut($item->toy);
                }
                for ($i = 0; $i < $item->quantity; $i++) {
                    Transaction::create([
                        'user_id' => Auth::id(),
                        'toy_id' => $item->toy->id,
                        'order_id' => $order->id,
                        'tanggal_sewa' => $today,
                        'due_date' => $today->copy()->addDays($defaultToyDurationDays),
                        'status' => 'sewa',
                    ]);
                }
                $endCandidate = $today->copy()->addDays($defaultToyDurationDays);
                if ($endCandidate->gt($maxEnd)) {
                    $maxEnd = $endCandidate;
                }
            } elseif ($item->rentalPackage) {
                $price = $item->rentalPackage->price * $item->quantity;
                $total += $price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'rental_package_id' => $item->rentalPackage->id,
                    'quantity' => $item->quantity,
                    'price' => $item->rentalPackage->price,
                ]);
                // Decrement stock for each toy in the package and create transactions
                $dueDate = $today->copy()->addDays($item->rentalPackage->duration_days);
                foreach ($item->rentalPackage->toys as $pkgToy) {
                    $needed = $pkgToy->pivot->quantity * $item->quantity;
                    $pkgToy->decrement('stok', $needed);
                    if ($pkgToy->stok <= 0) {
                        $this->notifyAdminsStockOut($pkgToy);
                    }
                    for ($i = 0; $i < $needed; $i++) {
                        Transaction::create([
                            'user_id' => Auth::id(),
                            'toy_id' => $pkgToy->id,
                            'order_id' => $order->id,
                            'tanggal_sewa' => $today,
                            'due_date' => $dueDate,
                            'status' => 'sewa',
                        ]);
                    }
                }
                if ($dueDate->gt($maxEnd)) {
                    $maxEnd = $dueDate;
                }
            }
        }

        $order->update([
            'end_date' => $maxEnd,
            'total_price' => $total,
            'status' => 'Pending',
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'sewa',
            'description' => 'Checkout dan membuat order',
            'properties' => ['order_id' => $order->id, 'total_price' => $total],
        ]);

        // Clear cart
        $cart->items()->delete();

        return redirect()->route('user.history')->with('success', 'Checkout berhasil. Transaksi telah dibuat.');
    }

    protected function authorizeItem(CartItem $item): void
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        if ($item->cart_id !== $cart->id) {
            abort(403);
        }
    }

    protected function notifyAdminsStockOut(Toy $toy): void
    {
        $admins = \App\Models\User::whereIn('role', ['admin', 'super_admin'])->get();
        foreach ($admins as $admin) {
            $admin->notify(new StockOutNotification($toy->id, $toy->nama));
        }
    }
}
