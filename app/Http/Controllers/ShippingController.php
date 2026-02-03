<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Shipping;
use App\Notifications\OrderStatusNotification;

class ShippingController extends Controller
{
    public function userCreate(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        if (!in_array($order->status, ['Dibayar', 'Diproses'])) {
            return redirect()->route('user.orders')->with('error', 'Order belum dibayar, tidak bisa atur pengiriman.');
        }
        $shipping = $order->shipping;
        return view('shipping.user.create', compact('order', 'shipping'));
    }

    public function userStore(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        $request->validate([
            'address' => 'required|string|min:10',
            'schedule_at' => 'required|date|after:now',
        ]);

        $shipping = Shipping::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id' => Auth::id(),
                'address' => $request->address,
                'schedule_at' => $request->schedule_at,
                'status' => 'Diproses',
            ]
        );

        $order->update(['status' => 'Diproses']);

        return redirect()->route('user.orders')->with('success', 'Pengiriman diatur. Menunggu diproses admin.');
    }

    public function adminIndex()
    {
        $shippings = Shipping::with(['order', 'user'])->orderByDesc('id')->get();
        return view('shipping.admin.index', compact('shippings'));
    }

    public function updateStatus(Request $request, Shipping $shipping)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Dikirim,Diterima',
            'tracking_number' => 'nullable|string|max:255',
        ]);
        $shipping->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number,
            'delivered_at' => $request->status === 'Diterima' ? now() : null,
        ]);
        if ($request->status === 'Dikirim') {
            $shipping->order->update(['status' => 'Dikirim']);
            $shipping->order->user?->notify(new OrderStatusNotification($shipping->order_id, 'Dikirim'));
        } elseif ($request->status === 'Diterima') {
            $shipping->order->update(['status' => 'Aktif Disewa']);
            $shipping->order->user?->notify(new OrderStatusNotification($shipping->order_id, 'Aktif Disewa'));
        } else {
            $shipping->order->update(['status' => 'Diproses']);
            $shipping->order->user?->notify(new OrderStatusNotification($shipping->order_id, 'Diproses'));
        }
        return back()->with('success', 'Status pengiriman diperbarui.');
    }
}
