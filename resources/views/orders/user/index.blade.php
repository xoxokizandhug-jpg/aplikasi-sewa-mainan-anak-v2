@extends('layouts.app')

@section('title', 'Orders Saya')
@section('header_title', 'Orders Saya')
@section('header_subtitle', 'Daftar order sewa')

@section('content')
<div class="card bg-white">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->start_date }}</td>
            <td>{{ $order->end_date }}</td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td><span class="badge bg-info">{{ $order->status }}</span></td>
            <td class="text-end">
              <div class="d-flex gap-2 justify-content-end">
                <a class="btn btn-sm btn-secondary" href="{{ route('user.orders.invoice', $order->id) }}">Unduh Invoice</a>
                @if($order->status === 'Pending')
                  <a class="btn btn-sm btn-primary" href="{{ route('user.orders.pay', $order->id) }}">Bayar</a>
                @endif
                @if(in_array($order->status, ['Dibayar','Diproses']))
                  <a class="btn btn-sm btn-warning" href="{{ route('user.orders.shipping', $order->id) }}">Atur Pengiriman</a>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada order.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  </div>
@endsection
