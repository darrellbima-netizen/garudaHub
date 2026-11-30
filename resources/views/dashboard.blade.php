@extends('layouts.app')
@section('title', 'Dashboard - GarudaHub')
@section('content')
<div class="card">
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong>{{ $user->nama }}</strong>!</p>
    <p>Role akun: <span class="tag">{{ $user->role }}</span></p>
    <div class="row">
        <div class="card">
            <h2>{{ $myProjectCount }}</h2>
            <p class="muted">{{ $user->role === 'klien' ? 'Proyek milik saya' : 'Total proyek' }}</p>
        </div>
        <div class="card">
            <h2>{{ $myBidCount }}</h2>
            <p class="muted">{{ $user->role === 'developer' ? 'Penawaran saya' : 'Total penawaran' }}</p>
        </div>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('projects.index') }}">Lihat Proyek</a>
        @if($user->role === 'klien')
            <a class="btn secondary" href="{{ route('projects.create') }}">Buat Proyek</a>
        @endif
    </div>
</div>
<div class="card">
    <h2>Proyek Terbaru</h2>
    @forelse($projects as $project)
        <p><a href="{{ route('projects.show', $project->id) }}"><strong>{{ $project->judul }}</strong></a><br>
        <span class="muted">Oleh {{ $project->client->nama }} · {{ ucfirst($project->status) }}</span></p>
    @empty
        <p>Belum ada proyek.</p>
    @endforelse
</div>
@endsection
