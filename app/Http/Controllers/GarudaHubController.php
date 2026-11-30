<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GarudaHubController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $projects = Project::with('client')->latest()->take(5)->get();

        $myProjectCount = $user->role === 'klien'
            ? Project::where('client_id', $user->id)->count()
            : Project::count();

        $myBidCount = $user->role === 'developer'
            ? Bid::where('developer_id', $user->id)->count()
            : Bid::count();

        return view('dashboard', compact('user', 'projects', 'myProjectCount', 'myBidCount'));
    }

    public function projects()
    {
        $projects = Project::with(['client', 'bids'])
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function createProject()
    {
        abort_unless(auth()->user()->role === 'klien', 403);
        return view('projects.create');
    }

    public function storeProject(Request $request)
    {
        abort_unless(auth()->user()->role === 'klien', 403);

        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string|max:10000',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date|after_or_equal:today',
        ]);

        $project = auth()->user()->projects()->create([
            ...$data,
            'status' => 'terbuka',
        ]);

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Proyek berhasil dibuat.');
    }

    public function showProject(int $project)
    {
        $project = Project::with([
            'client',
            'bids.developer.receivedRatings',
            'bids.rating',
        ])->findOrFail($project);

        return view('projects.show', compact('project'));
    }

    public function storeBid(Request $request, int $project)
    {
        abort_unless(auth()->user()->role === 'developer', 403);

        $projectData = Project::findOrFail($project);
        abort_unless($projectData->status === 'terbuka', 422, 'Proyek sudah ditutup.');
        abort_if($projectData->client_id === auth()->id(), 403, 'Tidak dapat menawar proyek sendiri.');

        $data = $request->validate([
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string|max:10000',
        ]);

        $exists = Bid::where('project_id', $projectData->id)
            ->where('developer_id', auth()->id())->exists();

        if ($exists) {
            return back()->withErrors(['bid' => 'Kamu sudah mengirim penawaran untuk proyek ini.']);
        }

        auth()->user()->bids()->create([
            ...$data,
            'project_id' => $projectData->id,
        ]);

        return back()->with('success', 'Penawaran berhasil dikirim.');
    }

    public function pickWinner(int $bid)
    {
        abort_unless(auth()->user()->role === 'klien', 403);

        DB::transaction(function () use ($bid) {
            $selectedBid = Bid::findOrFail($bid);
            $project = Project::whereKey($selectedBid->project_id)->lockForUpdate()->firstOrFail();

            abort_unless($project->client_id === auth()->id(), 403);
            abort_unless($project->status === 'terbuka', 422, 'Proyek sudah ditutup.');

            Bid::where('project_id', $project->id)->update(['is_winner' => false]);
            $selectedBid->update(['is_winner' => true]);
            $project->update(['status' => 'ditutup']);
        });

        return back()->with('success', 'Developer berhasil dipilih sebagai pemenang.');
    }

    public function storeRating(Request $request, int $bid)
    {
        abort_unless(auth()->user()->role === 'klien', 403);

        $data = $request->validate([
            'score' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $winningBid = Bid::with('project')->findOrFail($bid);
        abort_unless($winningBid->project->client_id === auth()->id(), 403);
        abort_unless($winningBid->is_winner, 422, 'Rating hanya untuk developer pemenang.');

        if (Rating::where('bid_id', $winningBid->id)->exists()) {
            return back()->withErrors(['rating' => 'Rating untuk proyek ini sudah pernah diberikan.']);
        }

        Rating::create([
            'bid_id' => $winningBid->id,
            'client_id' => auth()->id(),
            'developer_id' => $winningBid->developer_id,
            'score' => $data['score'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('success', 'Rating berhasil diberikan. Terima kasih!');
    }
}
