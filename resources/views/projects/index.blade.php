@extends('layouts.app')
@section('title', 'Daftar Proyek - GarudaHub')
@section('content')
<div class="card">
    <div class="actions" style="justify-content:space-between">
        <h1>Daftar Proyek</h1>
        @if(auth()->user()->role === 'klien')
            <a class="btn" href="{{ route('projects.create') }}">+ Buat Proyek</a>
        @endif
    </div>
    @forelse($projects as $project)
        <div class="card">
            <h2 class="project-title"><a href="{{ route('projects.show', $project->id) }}">{{ $project->judul }}</a></h2>
            <p class="muted">Klien: {{ $project->client->nama }} · Kategori: {{ $project->kategori }}</p>
            <p>{{ \Illuminate\Support\Str::limit($project->deskripsi, 160) }}</p>
            <p>Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
            <p><span class="tag">{{ $project->status }}</span> · {{ $project->bids->count() }} penawaran</p>
            <a class="btn" href="{{ route('projects.show', $project->id) }}">Lihat Detail</a>
        </div>
    @empty
        <p>Belum ada proyek yang tersedia.</p>
    @endforelse
</div>
@endsection
