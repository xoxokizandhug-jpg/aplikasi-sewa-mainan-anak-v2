@extends('layouts.app')

@section('title', 'Pembayaran Order')
@section('header_title', 'Pembayaran Order')
@section('header_subtitle', 'Transfer Bank')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card bg-white">
      <div class="card-body">
        <h5 class="mb-3">Instruksi Transfer Bank</h5>
        <ul class="mb-4">
          <li>Bank: BCA</li>
          <li>No. Rekening: 123-456-7890</li>
          <li>Nama: Aplikasi Sewa Mainan</li>
          <li>Total Dibayar: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></li>
          <li>Kode Order: #{{ $order->id }}</li>
        </ul>

        <form action="{{ route('user.orders.pay.store', $order->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label">Jumlah Transfer (Rp)</label>
            <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $order->total_price) }}" min="0" required>
            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Referensi/No. Resi</label>
            <input type="text" class="form-control @error('reference') is-invalid @enderror" name="reference" value="{{ old('reference') }}" placeholder="Opsional">
            @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Bukti Transfer (jpg/png/pdf)</label>
            <input type="file" class="form-control @error('proof') is-invalid @enderror" name="proof" accept=".jpg,.jpeg,.png,.pdf">
            @error('proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('user.orders') }}" class="btn btn-secondary">Kembali</a>
          <button class="btn btn-primary">Kirim Pembayaran</button>
        </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
