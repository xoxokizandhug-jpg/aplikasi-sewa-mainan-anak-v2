@extends('layouts.app')

@section('title', 'Notifikasi Sistem')
@section('header_title', 'Notifikasi')
@section('header_subtitle', 'Notifikasi untuk Admin/Super Admin')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card bg-white">
      <div class="card-header">
        <h5 class="card-title">Notifikasi</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover datatable">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Jenis</th>
                <th>Pesan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($notifications as $n)
              @php $data = $n->data ? (is_array($n->data) ? $n->data : json_decode($n->data, true)) : []; @endphp
              <tr>
                <td>{{ \Carbon\Carbon::parse($n->created_at)->format('d M Y H:i') }}</td>
                <td><span class="badge bg-info">{{ $data['type'] ?? class_basename($n->type) }}</span></td>
                <td>{{ $data['message'] ?? '-' }}</td>
              </tr>
              @empty
              <tr><td colspan="3" class="text-center">Belum ada notifikasi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
