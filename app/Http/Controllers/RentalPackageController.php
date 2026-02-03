<?php

namespace App\Http\Controllers;

use App\Models\RentalPackage;
use App\Models\Toy;
use Illuminate\Http\Request;

class RentalPackageController extends Controller
{
    public function index()
    {
        $packages = RentalPackage::with('toys')->get();
        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        $toys = Toy::all();
        return view('packages.create', compact('toys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'toys' => 'required|array',
            'toys.*' => 'exists:toys,id',
            'quantities' => 'required|array',
        ]);

        $package = RentalPackage::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
        ]);

        // Attach toys with quantities
        foreach ($request->toys as $toyId) {
            $quantity = $request->quantities[$toyId] ?? 1;
            $package->toys()->attach($toyId, ['quantity' => $quantity]);
        }

        return redirect()->route('admin.packages')->with('success', 'Paket Sewa berhasil dibuat.');
    }

    public function edit(RentalPackage $package)
    {
        $toys = Toy::all();
        return view('packages.edit', compact('package', 'toys'));
    }

    public function update(Request $request, RentalPackage $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'toys' => 'required|array',
            'toys.*' => 'exists:toys,id',
            'quantities' => 'required|array',
        ]);

        $package->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
        ]);

        // Sync toys with quantities
        $syncData = [];
        foreach ($request->toys as $toyId) {
            $quantity = $request->quantities[$toyId] ?? 1;
            $syncData[$toyId] = ['quantity' => $quantity];
        }
        $package->toys()->sync($syncData);

        return redirect()->route('admin.packages')->with('success', 'Paket Sewa berhasil diperbarui.');
    }

    public function destroy(RentalPackage $package)
    {
        $package->delete();
        return redirect()->route('admin.packages')->with('success', 'Paket Sewa berhasil dihapus.');
    }

    // User: Catalog
    public function catalog()
    {
        $packages = RentalPackage::with('toys')->get();
        return view('packages.catalog', compact('packages'));
    }
}
