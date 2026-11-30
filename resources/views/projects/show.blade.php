@extends('layouts.app')
@section('title', $project->judul . ' - GarudaHub')
@section('content')
<div class="card">
    <h1>{{ $project->judul }}</h1>
    <p class="muted">Oleh {{ $project->client->nama }} · {{ $project->kategori }}</p>
    <p>{{ $project->deskripsi }}</p>
    <p>Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
    <p>Batas lelang: {{ $project->batas_lelang }} · Status: <span class="tag">{{ $project->status }}</span></p>
</div>

@if(auth()->user()->role === 'developer' && $project->status === 'terbuka' && $project->client_id !== auth()->id())
<div class="card">
    <h2>Ajukan Penawaran</h2>
    <form method="POST" action="{{ route('bids.store.web', $project->id) }}">
        @csrf
        <div class="row">
            <div><label>Harga (Rp)</label><input type="number" name="harga" min="1" required></div>
            <div><label>Durasi (hari)</label><input type="number" name="durasi" min="1" required></div>
        </div>
        <label>Proposal</label><textarea name="proposal" required></textarea>
        <p><button type="submit">Kirim Penawaran</button></p>
    </form>
</div>
@endif

<div class="card">
    <h2>Daftar Penawaran ({{ $project->bids->count() }})</h2>
    @forelse($project->bids as $bid)
        <div class="card">
            <h3>{{ $bid->developer->nama }}
                @if($bid->is_winner)<span class="tag">Pemenang</span>@endif
            </h3>
            <p>Harga: Rp {{ number_format($bid->harga, 0, ',', '.') }} · Durasi: {{ $bid->durasi }} hari</p>
            <p>{{ $bid->proposal }}</p>
            @php
                $avg = $bid->developer->receivedRatings->avg('score');
                $count = $bid->developer->receivedRatings->count();
            @endphp
            <p class="muted">Rating developer: {{ $count ? number_format($avg, 1) . '/5 (' . $count . ' rating)' : 'Belum ada rating' }}</p>

            @if(auth()->user()->role === 'klien' && $project->client_id === auth()->id() && $project->status === 'terbuka')
                <form method="POST" action="{{ route('bids.winner', $bid->id) }}" onsubmit="return confirm('Pilih developer ini sebagai pemenang?')">
                    @csrf<button type="submit">Pilih sebagai Pemenang</button>
                </form>
            @endif

            @if(auth()->user()->role === 'klien' && $project->client_id === auth()->id() && $bid->is_winner)
                @if($bid->rating)
                    <p><strong>Rating diberikan:</strong> {{ $bid->rating->score }}/5</p>
                    @if($bid->rating->comment)<p>{{ $bid->rating->comment }}</p>@endif
                @else
                    <form method="POST" action="{{ route('ratings.store.web', $bid->id) }}">
                        @csrf
                        <label>Rating (1-5 bintang)</label>
                        <select name="score" required>
                            <option value="">Pilih rating</option>
                            @for($i=5; $i>=1; $i--)<option value="{{ $i }}">{{ $i }} bintang</option>@endfor
                        </select>
                        <label>Komentar (opsional)</label><textarea name="comment" maxlength="1000"></textarea>
                        <p><button type="submit">Kirim Rating</button></p>
                    </form>
                @endif
            @endif
        </div>
    @empty
        <p>Belum ada penawaran untuk proyek ini.</p>
    @endforelse
</div>
@endsection
