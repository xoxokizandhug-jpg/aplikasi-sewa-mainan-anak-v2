@extends('layouts.app')

@section('title', 'Daftar Transaksi')
@section('header_title', 'Transaksi')
@section('header_subtitle', 'Kelola Peminjaman')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header">
                <h5 class="card-title">Daftar Transaksi Peminjaman</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Penyewa</th>
                                <th>Mainan</th>
                                <th>Tanggal Sewa</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $transaction)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $transaction->user->name ?? 'User Terhapus' }}</td>
                                <td>{{ $transaction->toy->nama ?? 'Mainan Terhapus' }}</td>
                                <td>{{ \Carbon\Carbon::parse($transaction->tanggal_sewa)->format('d M Y') }}</td>
                                <td>
                                    @if($transaction->tanggal_kembali)
                                        {{ \Carbon\Carbon::parse($transaction->tanggal_kembali)->format('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->status == 'sewa')
                                        <span class="badge bg-warning">Sedang Disewa</span>
                                    @elseif($transaction->status == 'kembali')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->status == 'sewa')
                                        <a href="{{ route('admin.transactions.return.form', $transaction->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-undo"></i> Proses Pengembalian
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($('.datatable').length > 0) {
            $('.datatable').DataTable({
                "bFilter": true,
            });
        }
    });
</script>
@endpush
