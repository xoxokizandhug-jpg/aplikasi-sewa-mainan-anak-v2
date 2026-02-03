@extends('layouts.app')

@section('title', 'Pengiriman')
@section('header_title', 'Pengiriman')
@section('header_subtitle', 'Kelola status pengiriman')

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
            <th>Alamat</th>
            <th>Jadwal</th>
            <th>Status</th>
            <th>Resi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($shippings as $s)
          <tr>
            <td>{{ $s->id }}</td>
            <td>#{{ $s->order_id }}</td>
            <td>{{ $s->user->nama ?? $s->user->email }}</td>
            <td style="max-width: 260px;">{{ $s->address }}</td>
            <td>{{ $s->schedule_at }}</td>
            <td><span class="badge bg-info">{{ $s->status }}</span></td>
            <td>{{ $s->tracking_number ?? '-' }}</td>
            <td>
              <form action="{{ route('admin.shippings.status', $s->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                @method('PUT')
                <select name="status" class="form-select form-select-sm" required>
                  <option value="Diproses" {{ $s->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                  <option value="Dikirim" {{ $s->status === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                  <option value="Diterima" {{ $s->status === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                </select>
                <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="No. Resi (opsional)" value="{{ $s->tracking_number }}">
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
