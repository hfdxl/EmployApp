@extends('admin.layouts.index')

@section('title', 'Data Absensi')

@section('list')
    <span class="crumb">Absensi</span><span class="sep">/</span><span class="crumb active">Data Absensi</span>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h2>Absensi</h2>
                <p class="muted">Hadir, cuti, dan izin. Cuti dan izin wajib mencantumkan alasan serta lampiran PDF.</p>
            </div>
            <div class="card-actions">
                <button class="btn btn-primary" type="button" data-modal-open="modal-create-absensi">Tambah Absensi</button>
            </div>
        </div>
        <div class="card-body">
            <div class="toolbar">
                <input id="search-absensi" class="input" type="search" placeholder="Cari karyawan atau alasan…">
                <span id="count-absensi" class="muted"></span>
            </div>
            <div class="table-wrap">
                <table class="table" id="table-absensi">
                    <thead>
                    <tr>
                        <th>Aksi</th><th>Karyawan</th><th>ID Karyawan</th><th>Jenis</th>
                        <th>Tanggal</th><th>Alasan</th><th>Status</th><th>Lampiran</th>
                    </tr>
                    </thead>
                    <tbody><tr><td colspan="8" class="empty">Memuat data…</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>

    @include('admin.absensi.view.create')
    @include('admin.absensi.view.edit')
    @include('admin.absensi.view.detail')
@endsection

@section('javascript')
    @include('admin.absensi.script.list')
    @include('admin.absensi.script.create')
    @include('admin.absensi.script.edit')
    @include('admin.absensi.script.detail')
    @include('admin.absensi.script.delete')
    @include('admin.absensi.script.approval')
@endsection
