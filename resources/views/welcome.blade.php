@extends('layouts.app')

@section('title', 'GarudaHub - Beranda')

@section('content')
<div class="card">
    <h1>Selamat Datang di GarudaHub</h1>
    <p>Platform sederhana untuk mempertemukan klien dengan developer dalam pengerjaan proyek digital.</p>
    <a class="btn" href="{{ route('login') }}">Login</a>
</div>
@endsection
