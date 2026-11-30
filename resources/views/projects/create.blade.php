@extends('layouts.app')
@section('title', 'Buat Proyek - GarudaHub')
@section('content')
<div class="card">
    <h1>Buat Proyek Baru</h1>
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <label>Judul Proyek</label><input name="judul" value="{{ old('judul') }}" required maxlength="200">
        <label>Deskripsi</label><textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>
        <label>Kategori</label><input name="kategori" value="{{ old('kategori') }}" placeholder="Web, Mobile, dan sebagainya" required>
        <div class="row">
            <div><label>Budget Minimum (Rp)</label><input type="number" name="budget_min" min="0" value="{{ old('budget_min', 0) }}" required></div>
            <div><label>Budget Maksimum (Rp)</label><input type="number" name="budget_max" min="0" value="{{ old('budget_max') }}" required></div>
        </div>
        <label>Batas Lelang</label><input type="date" name="batas_lelang" min="{{ date('Y-m-d') }}" value="{{ old('batas_lelang') }}" required>
        <p class="actions"><button type="submit">Simpan Proyek</button><a class="btn secondary" href="{{ route('projects.index') }}">Batal</a></p>
    </form>
</div>
@endsection
