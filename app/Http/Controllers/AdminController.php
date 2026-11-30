<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Game;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak memiliki akses ke halaman Admin.');
        }

        $totalGame = Game::count();
        $totalKategori = Category::count();
        $totalUser = User::count();

        $gameTerbaru = Game::latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalGame',
            'totalKategori',
            'totalUser',
            'gameTerbaru'
        ));
    }
}
