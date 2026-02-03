@extends('layouts.app')

@section('title', 'Laporan Penyewaan')
@section('header_title', 'Laporan Penyewaan')
@section('header_subtitle', 'Aktivitas sewa & pengembalian')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card bg-white">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title">Penyewaan</h5>
        <div>
          <a href="{{ route(str_starts_with(Route::currentRouteName(), 'admin') ? 'admin.reports.finance' : 'super_admin.reports.finance') }}" class="btn btn-outline-secondary btn-sm">Laporan Keuangan</a>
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
        <div class="mb-3 d-flex gap-4">
          <div><strong>Total Sewa:</strong> {{ $rentCount }}</div>
          <div><strong>Total Kembali:</strong> {{ $returnCount }}</div>
          <div><strong>Total Denda:</strong> Rp {{ number_format($penaltyTotal, 0, ',', '.') }}</div>
        </div>
        <div class="table-responsive">
          <table class="table table-striped table-hover datatable">
            <thead>
              <tr>
                <th>Waktu Sewa</th>
                <th>User</th>
                <th>Mainan</th>
                <th>Status</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Order</th>
              </tr>
            </thead>
            <tbody>
              @foreach($transactions as $t)
              <tr>
                <td>{{ \Carbon\Carbon::parse($t->tanggal_sewa)->format('d M Y H:i') }}</td>
                <td>{{ $t->user->name ?? '-' }}</td>
                <td>{{ $t->toy->nama ?? '-' }}</td>
                <td><span class="badge {{ $t->status === 'kembali' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($t->status) }}</span></td>
                <td>{{ $t->due_date ? \Carbon\Carbon::parse($t->due_date)->format('d M Y') : '-' }}</td>
                <td>{{ $t->tanggal_kembali ? \Carbon\Carbon::parse($t->tanggal_kembali)->format('d M Y') : '-' }}</td>
                <td>Rp {{ number_format($t->penalty_amount ?? 0, 0, ',', '.') }}</td>
                <td>#{{ $t->order_id ?? '-' }}</td>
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
