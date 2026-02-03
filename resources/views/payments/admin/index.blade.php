@extends('layouts.app')

@section('title', 'Pembayaran')
@section('header_title', 'Pembayaran')
@section('header_subtitle', 'Verifikasi pembayaran')

@section('content')
<div class="card bg-white">
  <div class="card-body">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Order</th>
            <th>User</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Bukti</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td>#{{ $p->order_id }}</td>
            <td>{{ $p->user->nama ?? $p->user->email }}</td>
            <td>{{ ucfirst(str_replace('_',' ', $p->method)) }}</td>
            <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
            <td><span class="badge bg-info">{{ $p->status }}</span></td>
            <td>
              @if($p->proof_path)
                <a href="{{ asset('storage/'.$p->proof_path) }}" target="_blank">Lihat</a>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
            <td class="d-flex gap-2">
              <form action="{{ route('admin.payments.verify', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-sm btn-success">Verifikasi</button>
              </form>
              <form action="{{ route('admin.payments.reject', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-sm btn-danger">Tolak</button>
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
