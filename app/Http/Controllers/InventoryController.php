<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // 1. List all medical supplies and stock levels
    public function index()
    {
        $inventories = Inventory::all();
        return view('inventories.index', compact('inventories'));
    }

    // 2. Show the Add Supply form
    public function create()
    {
        return view('inventories.create');
    }

    // 3. Store new supply item
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'stock_level' => 'required|integer|min:0',
        ]);

        Inventory::create($request->all());

        return redirect()->route('inventories.index')->with('success', 'Medical supply added to inventory!');
    }

    // 4. Show the Edit form (for restocking)
    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', compact('inventory'));
    }

    // 5. Update stock levels
    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'added_stock' => 'nullable|integer|min:0',
            'stock_level' => 'required|integer|min:0',
        ]);

        $inventory->item_name = $request->item_name;

        if ($request->filled('added_stock') && $request->added_stock > 0) {
            $inventory->stock_level += $request->added_stock;
        } else {
            $inventory->stock_level = $request->stock_level;
        }

        $inventory->save();

        return redirect()->route('inventories.index')->with('success', 'Inventory updated successfully!');
    }

    // 6. Delete an item from inventory
    public function destroy(Inventory $inventory)
    {
        // Add a backend safeguard to prevent manual URL deletion if stock is not 0
        if ($inventory->stock_level > 0) {
            return redirect()->route('inventories.index')->withErrors(['error' => 'Cannot delete items that still have stock.']);
        }

        $inventory->delete();

        return redirect()->route('inventories.index')->with('success', 'Item successfully removed from inventory.');
    }
}
