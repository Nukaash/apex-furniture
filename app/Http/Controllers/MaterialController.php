<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::when($request->search, function ($query, $search) {
                $query->where('sku', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('supplier_name', 'like', "%{$search}%");
            })
            ->when($request->material_type, fn ($q, $type) => $q->where('material_type', $type))
            ->when($request->stock === 'low', fn ($q) => $q->whereColumn('quantity_in_stock', '<=', 'reorder_level'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:40|unique:materials,sku',
            'name' => 'required|string|max:255',
            'material_type' => 'required|in:Timber & Boards,Hardware & Fittings,Fabric & Leather,Finishes & Adhesives',
            'unit' => 'required|string|max:30',
            'quantity_in_stock' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
        ]);

        $validated['sku'] = strtoupper($validated['sku']);

        Material::create($validated);

        return redirect()->route('materials.index')->with('success', 'Raw material added to inventory.');
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:40|unique:materials,sku,' . $material->id,
            'name' => 'required|string|max:255',
            'material_type' => 'required|in:Timber & Boards,Hardware & Fittings,Fabric & Leather,Finishes & Adhesives',
            'unit' => 'required|string|max:30',
            'quantity_in_stock' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
        ]);

        $validated['sku'] = strtoupper($validated['sku']);

        $material->update($validated);

        return redirect()->route('materials.index')->with('success', 'Inventory material updated.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Material deleted from inventory.');
    }
}
