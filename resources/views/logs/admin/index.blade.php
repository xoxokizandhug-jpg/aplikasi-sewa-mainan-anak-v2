@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('header_title', 'Log Aktivitas')
@section('header_subtitle', 'Seluruh aktivitas sistem')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card bg-white">
      <div class="card-header">
        <h5 class="card-title">Log All</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover datatable">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Aksi</th>
                <th>Deskripsi</th>
                <th>IP</th>
                <th>UA</th>
              </tr>
            </thead>
            <tbody>
              @forelse($logs as $log)
              <tr>
                <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}</td>
                <td>{{ $log->user->name ?? '-' }}</td>
                <td><span class="badge bg-info">{{ $log->action }}</span></td>
                <td>{{ $log->description ?? '-' }}</td>
                <td>{{ $log->ip_address ?? '-' }}</td>
                <td class="text-truncate" style="max-width:260px">{{ $log->user_agent ?? '-' }}</td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center">Belum ada log aktivitas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
