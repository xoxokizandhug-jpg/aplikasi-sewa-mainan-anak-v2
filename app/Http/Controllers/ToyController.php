<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Toy;
use Illuminate\Http\Request;

class ToyController extends Controller
{
    // Admin: List all toys
    public function index()
    {
        $toys = Toy::with('category')->get();
        return view('toys.index', compact('toys'));
    }

    // Admin: Show create form
    public function create()
    {
        $categories = Category::all();
        return view('toys.create', compact('categories'));
    }

    // Admin: Store new toy
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Toy::create($request->all());

        return redirect()->route('admin.toys')->with('success', 'Mainan berhasil ditambahkan.');
    }

    // Admin: Show edit form
    public function edit(Toy $toy)
    {
        $categories = Category::all();
        return view('toys.edit', compact('toy', 'categories'));
    }

    // Admin: Update toy
    public function update(Request $request, Toy $toy)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $toy->update($request->all());

        return redirect()->route('admin.toys')->with('success', 'Mainan berhasil diperbarui.');
    }

    // Admin: Delete toy
    public function destroy(Toy $toy)
    {
        $toy->delete();
        return redirect()->route('admin.toys')->with('success', 'Mainan berhasil dihapus.');
    }

    // User: Catalog & Search
    public function catalog(Request $request)
    {
        $query = Toy::with('category');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }
        
        if ($request->has('category_id') && $request->category_id != '') {
             $query->where('category_id', $request->category_id);
        }

        $toys = $query->get();
        $categories = Category::all();

        return view('catalog.index', compact('toys', 'categories'));
    }
}
