<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    // Klien memberi rating hanya kepada developer pemenang proyek miliknya.
    public function store(Request $request, int $bid)
    {
        $user = $request->user();

        abort_unless($user->role === 'klien', 403,
            'Hanya klien yang dapat memberikan rating.');

        $validated = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $winningBid = Bid::with('project')->findOrFail($bid);

        abort_unless($winningBid->project->client_id === $user->id, 403,
            'Anda hanya dapat memberi rating pada proyek milik sendiri.');

        abort_unless($winningBid->is_winner, 422,
            'Rating hanya dapat diberikan kepada developer pemenang.');

        abort_if(Rating::where('bid_id', $winningBid->id)->exists(), 409,
            'Rating untuk proyek ini sudah pernah diberikan.');

        $rating = Rating::create([
            'bid_id' => $winningBid->id,
            'client_id' => $user->id,
            'developer_id' => $winningBid->developer_id,
            'score' => $validated['score'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Rating developer berhasil disimpan.',
            'data' => $rating->load('client:id,nama'),
        ], 201);
    }

    // Menampilkan rating dan rata-rata milik seorang developer.
    public function developerRatings(int $developer)
    {
        $user = User::where('role', 'developer')->findOrFail($developer);

        $ratings = Rating::with([
            'client:id,nama',
            'bid.project:id,judul',
        ])->where('developer_id', $user->id)
            ->latest('created_at')
            ->get();

        return response()->json([
            'developer' => $user->only(['id', 'nama']),
            'average_rating' => round((float) $ratings->avg('score'), 2),
            'total_ratings' => $ratings->count(),
            'ratings' => $ratings,
        ]);
    }
}
