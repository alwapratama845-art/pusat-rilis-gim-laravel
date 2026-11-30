<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminGameController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $query = Game::with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_game', 'ILIKE', "%{$search}%");
        }

        $games = $query->latest()->paginate(10)->withQueryString();

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $this->checkAdmin();

        $categories = Category::orderBy('nama_category')->get();

        return view('admin.games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'nama_game' => ['required', 'string', 'max:255'],
            'id_category' => ['required', 'exists:categories,id_category'],
            'deskripsi' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'link_itchio' => ['nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('games', 'public');
        }

        Game::create($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $this->checkAdmin();

        $categories = Category::orderBy('nama_category')->get();

        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'nama_game' => ['required', 'string', 'max:255'],
            'id_category' => ['required', 'exists:categories,id_category'],
            'deskripsi' => ['required', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'link_itchio' => ['nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('cover')) {
            if ($game->cover) {
                Storage::disk('public')->delete($game->cover);
            }

            $validated['cover'] = $request->file('cover')
                ->store('games', 'public');
        }

        $game->update($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        $this->checkAdmin();

        if ($game->cover) {
            Storage::disk('public')->delete($game->cover);
        }

        $game->delete();

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game berhasil dihapus.');
    }
}