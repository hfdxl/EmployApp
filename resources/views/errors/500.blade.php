@extends('admin.layouts.index')

@section('title', 'Terjadi kesalahan')
@section('content')
    <div class="card error-card">
        <div class="error-code">500</div>
        <h2>Terjadi kesalahan pada server</h2>
        <p class="muted">Coba muat ulang halaman beberapa saat lagi.</p>
        <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
    </div>
@endsection
