@extends('layouts.app')

@section('title', 'Atur Pengiriman')
@section('header_title', 'Atur Pengiriman')
@section('header_subtitle', 'Alamat & Jadwal')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card bg-white">
      <div class="card-body">
        <h5 class="mb-3">Order #{{ $order->id }}</h5>
        <p>Total: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
        <p>Status: <span class="badge bg-info">{{ $order->status }}</span></p>

        <form action="{{ route('user.orders.shipping.store', $order->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Alamat Pengiriman</label>
            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="4" required>{{ old('address', $shipping->address ?? '') }}</textarea>
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Jadwal Pengiriman</label>
            <input type="datetime-local" name="schedule_at" class="form-control @error('schedule_at') is-invalid @enderror" value="{{ old('schedule_at', optional($shipping->schedule_at)->format('Y-m-d\\TH:i')) }}" required>
            @error('schedule_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('user.orders') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">Simpan Pengiriman</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
