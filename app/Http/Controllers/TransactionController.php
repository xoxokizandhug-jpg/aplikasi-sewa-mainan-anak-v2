<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Toy;
use App\Models\ActivityLog;
use App\Notifications\ReturnProcessedNotification;
use App\Notifications\OrderStatusNotification;
use App\Notifications\StockOutNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // User: Rent a toy
    public function rent(Request $request, Toy $toy)
    {
        // Check stock
        if ($toy->stok <= 0) {
            return back()->with('error', 'Maaf, stok mainan ini sedang habis.');
        }

        // Create transaction
        Transaction::create([
            'user_id' => Auth::id(),
            'toy_id' => $toy->id,
            'tanggal_sewa' => Carbon::now(),
            'status' => 'sewa',
        ]);

        // Decrement stock
        $toy->decrement('stok');
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'sewa',
            'description' => 'Sewa mainan',
            'properties' => ['toy_id' => $toy->id, 'toy_nama' => $toy->nama],
        ]);
        if ($toy->stok <= 0) {
            $this->notifyAdminsStockOut($toy);
        }

        return redirect()->route('user.history')->with('success', 'Berhasil menyewa mainan! Silakan ambil mainan di toko.');
    }

    // User: History
    public function history()
    {
        $transactions = Transaction::with('toy')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.history', compact('transactions'));
    }

    // Admin: List all transactions
    public function index()
    {
        $transactions = Transaction::with(['user', 'toy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    // Admin: Return form
    public function returnForm(Transaction $transaction)
    {
        if ($transaction->status === 'kembali') {
            return back()->with('error', 'Transaksi sudah dikembalikan.');
        }
        return view('transactions.return', compact('transaction'));
    }

    // Admin: Process return with penalty and condition
    public function processReturn(Request $request, Transaction $transaction)
    {
        if ($transaction->status === 'kembali') {
            return back()->with('error', 'Transaksi sudah dikembalikan.');
        }

        $request->validate([
            'return_date' => 'required|date',
            'condition' => 'required|in:normal,rusak',
        ]);

        $returnDate = Carbon::parse($request->input('return_date'));
        $dueDate = $transaction->due_date ? Carbon::parse($transaction->due_date) : null;
        $lateDays = ($dueDate && $returnDate->gt($dueDate)) ? $returnDate->diffInDays($dueDate) : 0;
        $penalty = $lateDays > 0 ? ($transaction->toy->harga_sewa * 0.10 * $lateDays) : 0;

        $transaction->update([
            'tanggal_kembali' => $returnDate,
            'condition' => $request->input('condition'),
            'penalty_amount' => $penalty,
            'status' => 'kembali',
        ]);

        // Return stock
        $transaction->toy->increment('stok');

        // Update related order status if applicable
        if ($transaction->order) {
            $this->updateOrderStatus($transaction->order);
        }
        // Notify user about return processed
        $transaction->user?->notify(new ReturnProcessedNotification(
            $transaction->id,
            $transaction->toy->id,
            $transaction->toy->nama,
            $penalty
        ));

        return redirect()->route('admin.transactions')->with('success', 'Pengembalian diproses.');
    }

    protected function updateOrderStatus(\App\Models\Order $order): void
    {
        $totalTransactions = Transaction::where('order_id', $order->id)->count();
        $returned = Transaction::where('order_id', $order->id)->where('status', 'kembali')->count();
        if ($totalTransactions > 0 && $returned === $totalTransactions) {
            $order->update(['status' => 'Selesai']);
            $order->user?->notify(new OrderStatusNotification($order->id, 'Selesai'));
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
