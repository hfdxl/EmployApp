@extends('admin.layouts.index')

@section('title', 'Data Karyawan')

@section('list')
    <span class="crumb">Karyawan</span><span class="sep">/</span><span class="crumb active">Data Karyawan</span>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2>Data Karyawan</h2>
                <p class="muted">Tambah, lihat, ubah, dan hapus data karyawan.</p>
            </div>
            <div class="card-actions">
                <a class="btn btn-ghost" href="{{ route('admin.karyawan.export') }}">Download Excel</a>
                <a class="btn btn-ghost" href="{{ route('admin.karyawan.exportCsv') }}">Download CSV</a>
                <button class="btn btn-primary" type="button" data-modal-open="modal-create-karyawan">Tambah Karyawan</button>
            </div>
        </div>
        <div class="card-body">
            <div class="toolbar">
                <input id="search-karyawan" class="input" type="search" placeholder="Cari nama, NIK, atau email…">
                <span id="count-karyawan" class="muted"></span>
            </div>
            <div class="table-wrap">
                <table class="table" id="table-karyawan">
                    <thead>
                    <tr>
                        <th>Aksi</th><th>Nama</th><th>ID</th><th>JK</th>
                        <th>Tempat, Tgl Lahir</th><th>No. HP</th><th>Email</th>
                    </tr>
                    </thead>
                    <tbody><tr><td colspan="7" class="empty">Memuat data…</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('admin.karyawan.view.create')
    @include('admin.karyawan.view.edit')
    @include('admin.karyawan.view.detail')
@endsection

@section('javascript')
    @include('admin.karyawan.script.list')
    @include('admin.karyawan.script.create')
    @include('admin.karyawan.script.edit')
    @include('admin.karyawan.script.detail')
    @include('admin.karyawan.script.delete')
@endsection
