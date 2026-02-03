@extends('layouts.app')

@section('title', 'Kelola Orders')
@section('header_title', 'Kelola Orders')
@section('header_subtitle', 'Ubah status order')

@section('content')
<div class="card bg-white">
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Total</th>
            <th>Status</th>
            <th>Invoice</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->nama ?? $order->user->email }}</td>
            <td>{{ $order->start_date }}</td>
            <td>{{ $order->end_date }}</td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td><span class="badge bg-info">{{ $order->status }}</span></td>
            <td>
              <a class="btn btn-sm btn-secondary" href="{{ route('user.orders.invoice', $order->id) }}">Unduh</a>
            </td>
            <td>
              <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                @method('PUT')
                <select name="status" class="form-select form-select-sm" required>
                  @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                  @endforeach
                </select>
                <button class="btn btn-sm btn-primary">Update</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  </div>
@endsection
