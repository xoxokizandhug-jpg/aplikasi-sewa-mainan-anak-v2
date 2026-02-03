@extends('layouts.app')

@section('title', 'Keranjang')
@section('header_title', 'Keranjang Sewa')
@section('header_subtitle', 'Review pesanan Anda')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card bg-white">
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Item</th>
                <th>Jenis</th>
                <th>Qty</th>
                <th>Harga</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @php $subtotal = 0; @endphp
              @forelse($items as $item)
                @php
                  $name = $item->toy ? $item->toy->nama : ($item->rentalPackage->name ?? '');
                  $jenis = $item->toy ? 'Mainan' : 'Paket';
                  $hargaSatuan = $item->toy ? $item->toy->harga_sewa : ($item->rentalPackage->price ?? 0);
                  $subtotal += $hargaSatuan * $item->quantity;
                @endphp
                <tr>
                  <td>{{ $name }}</td>
                  <td>{{ $jenis }}</td>
                  <td>{{ $item->quantity }}</td>
                  <td>Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                  <td>
                    <form action="{{ route('user.cart.item.remove', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted">Keranjang kosong.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          <h5 class="mb-0">Subtotal: <span class="text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></h5>
          <div class="d-flex gap-2">
            <form action="{{ route('user.cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-secondary">Kosongkan</button>
            </form>
            <form action="{{ route('user.cart.checkout') }}" method="POST" onsubmit="return confirm('Lanjutkan checkout?')">
              @csrf
              <button class="btn btn-primary">Checkout</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
