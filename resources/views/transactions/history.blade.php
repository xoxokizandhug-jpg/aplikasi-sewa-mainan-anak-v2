@extends('layouts.app')

@section('title', 'Riwayat Sewa')
@section('header_title', 'Riwayat Sewa')
@section('header_subtitle', 'Daftar Mainan yang Anda Sewa')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header">
                <h5 class="card-title">Riwayat Transaksi</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mainan</th>
                                <th>Tanggal Sewa</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $transaction)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $transaction->toy->nama }}</td>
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
                                        <span class="badge bg-warning text-dark">Sedang Disewa</span>
                                    @else
                                        <span class="badge bg-success">Sudah Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada riwayat sewa.</td>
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
