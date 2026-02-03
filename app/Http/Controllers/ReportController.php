<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Payment;
use App\Models\Transaction;

class ReportController extends Controller
{
    public function finance(Request $request)
    {
        $start = Carbon::parse($request->input('start', Carbon::now()->startOfMonth()->toDateString()))->startOfDay();
        $end = Carbon::parse($request->input('end', Carbon::now()->toDateString()))->endOfDay();
        $payments = Payment::with(['order', 'user'])
            ->where('status', 'Verified')
            ->whereBetween('created_at', [$start, $end])
            ->orderByDesc('id')
            ->get();
        $total = $payments->sum('amount');
        return view('reports.admin.finance', compact('payments', 'total', 'start', 'end'));
    }

    public function rentals(Request $request)
    {
        $start = Carbon::parse($request->input('start', Carbon::now()->startOfMonth()->toDateString()))->startOfDay();
        $end = Carbon::parse($request->input('end', Carbon::now()->toDateString()))->endOfDay();
        $transactions = Transaction::with(['user', 'toy', 'order'])
            ->whereBetween('tanggal_sewa', [$start, $end])
            ->orderByDesc('id')
            ->get();
        $rentCount = $transactions->count();
        $returnCount = Transaction::where('status', 'kembali')
            ->whereBetween('tanggal_kembali', [$start, $end])
            ->count();
        $penaltyTotal = Transaction::whereBetween('tanggal_kembali', [$start, $end])->sum('penalty_amount');
        return view('reports.admin.rentals', compact('transactions', 'rentCount', 'returnCount', 'penaltyTotal', 'start', 'end'));
    }
}
