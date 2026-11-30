<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class AdminCategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::withCount('games')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.categories.index', compact(
            'categories',
            'search'
        ));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('admin.categories.create');
    }

    // Menyimpan kategori
    public function store(Request $request)
    {
        $request->validate([
            'nama_category' => ['required', 'string', 'max:255', 'unique:categories,nama_category'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Category::create([
            'nama_category' => $request->nama_category,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Menampilkan form edit kategori
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama_category' => [
                'required',
                'string',
                'max:255',
                'unique:categories,nama_category,' . $category->id_category . ',id_category'
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $category->update([
            'nama_category' => $request->nama_category,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->games()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki game!');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
