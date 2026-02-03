@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('header_title', 'Dashboard Super Admin')
@section('header_subtitle', 'Panel Utama')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header">
                <h5 class="card-title">Super Admin Overview</h5>
            </div>
            <div class="card-body">
                <h5>Selamat Datang, {{ Auth::user()->name }}!</h5>
                <p>Ini adalah halaman dashboard dengan akses penuh (Super Admin).</p>
                <div class="alert alert-info">
                    Role Anda: <strong>{{ Auth::user()->role }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
