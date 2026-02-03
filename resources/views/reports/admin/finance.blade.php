@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('header_title', 'Laporan Keuangan')
@section('header_subtitle', 'Pembayaran terverifikasi')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card bg-white">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title">Keuangan</h5>
        <div>
          <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.rentals' : 'super_admin.reports.rentals') }}" class="btn btn-outline-secondary btn-sm">Laporan Penyewaan</a>
        </div>
      </div>
      <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
          <div class="col-auto">
            <input type="date" name="start" class="form-control" value="{{ request('start', \Carbon\Carbon::parse($start)->format('Y-m-d')) }}">
          </div>
          <div class="col-auto">
            <input type="date" name="end" class="form-control" value="{{ request('end', \Carbon\Carbon::parse($end)->format('Y-m-d')) }}">
          </div>
          <div class="col-auto">
            <button class="btn btn-primary">Filter</button>
          </div>
        </form>
        <div class="mb-3">
          <strong>Total:</strong> Rp {{ number_format($total, 0, ',', '.') }}
        </div>
        <div class="table-responsive">
          <table class="table table-striped table-hover datatable">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Order</th>
                <th>User</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($payments as $p)
              <tr>
                <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y H:i') }}</td>
                <td>#{{ $p->order_id }}</td>
                <td>{{ $p->user->name ?? $p->user->email ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td>
                <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                <td><span class="badge bg-success">{{ $p->status }}</span></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
