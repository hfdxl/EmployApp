@extends('admin.layouts.index')

@section('title', 'Halaman tidak ditemukan')
@section('content')
    <div class="card error-card">
        <div class="error-code">404</div>
        <h2>Halaman tidak ditemukan</h2>
        <p class="muted">Alamat yang kamu buka tidak tersedia.</p>
        <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
    </div>
@endsection
