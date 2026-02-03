@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('header_title', 'Pengembalian')
@section('header_subtitle', 'Proses pengembalian mainan')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card bg-white">
      <div class="card-header">
        <h5 class="card-title">Proses Pengembalian</h5>
      </div>
      <div class="card-body">
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form action="{{ route('admin.transactions.return.process', $transaction->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="return_date" class="form-control" value="{{ old('return_date', \Carbon\Carbon::today()->format('Y-m-d')) }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kondisi Mainan</label>
            <select name="condition" class="form-control" required>
              <option value="normal" {{ old('condition')==='normal' ? 'selected' : '' }}>Normal</option>
              <option value="rusak" {{ old('condition')==='rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.transactions') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Proses Pengembalian</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
