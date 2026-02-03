<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ActivityLog;

class PaymentController extends Controller
{
    public function userCreate(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        return view('payments.user.create', compact('order'));
    }

    public function userStore(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:255',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payments', 'public');
        }

        Payment::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'method' => 'bank_transfer',
            'amount' => $request->amount,
            'status' => 'Pending',
            'reference' => $request->reference,
            'proof_path' => $proofPath,
            'paid_at' => null,
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'pembayaran',
            'description' => 'Mengirim pembayaran',
            'properties' => ['order_id' => $order->id, 'amount' => $request->amount],
        ]);

        return redirect()->route('user.orders')->with('success', 'Pembayaran dikirim, menunggu verifikasi admin.');
    }

    public function adminIndex()
    {
        $payments = Payment::with(['order', 'user'])->orderByDesc('id')->get();
        return view('payments.admin.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        $payment->update([
            'status' => 'Verified',
            'paid_at' => now(),
        ]);
        $payment->order->update(['status' => 'Dibayar']);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'payment_verified',
            'description' => 'Verifikasi pembayaran',
            'properties' => ['payment_id' => $payment->id, 'order_id' => $payment->order_id],
        ]);
        return back()->with('success', 'Pembayaran diverifikasi dan order ditandai Dibayar.');
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            'status' => 'Rejected',
        ]);
        $payment->order->update(['status' => 'Dibatalkan']);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'payment_rejected',
            'description' => 'Penolakan pembayaran',
            'properties' => ['payment_id' => $payment->id, 'order_id' => $payment->order_id],
        ]);
        return back()->with('success', 'Pembayaran ditolak dan order dibatalkan.');
    }

    public function invoiceDownload(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        $html = view('invoices.order', [
            'order' => $order->load(['items', 'user']),
            'payments' => Payment::where('order_id', $order->id)->get(),
        ])->render();

        $filename = "invoice-order-{$order->id}.html";
        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, $filename, [
            'Content-Type' => 'text/html',
        ]);
    }
}
