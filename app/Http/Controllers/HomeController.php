<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $gameUnggulan = Game::with('category')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('gameUnggulan'));
    }

   public function katalog()
{
    $games = Game::with('category')
        ->latest()
        ->paginate(8)
        ->withQueryString();

    $categories = Category::all();

    return view('katalog', compact('games', 'categories'));
}

    public function detailGame(Game $game)
    {
        $game->load('category');

        return view('detail-game', compact('game'));
    }
}
