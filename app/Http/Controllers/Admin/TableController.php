<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = TableRestaurant::latest()->paginate(10);
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero'   => 'required|unique:tables_restaurant',
            'capacite' => 'required|integer|min:1',
            'zone'     => 'required|in:interieur,terrasse,vip,jardin',
            'statut'   => 'required|in:libre,occupee,reservee,hors_service',
        ]);

        TableRestaurant::create($request->all());
        return redirect()->route('admin.tables.index')->with('success', 'Table créée.');
    }

    public function edit(TableRestaurant $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, TableRestaurant $table)
    {
        $request->validate([
            'numero'   => 'required|unique:tables_restaurant,numero,' . $table->id,
            'capacite' => 'required|integer|min:1',
            'zone'     => 'required|in:interieur,terrasse,vip,jardin',
            'statut'   => 'required|in:libre,occupee,reservee,hors_service',
        ]);

        $table->update($request->all());
        return redirect()->route('admin.tables.index')->with('success', 'Table modifiée.');
    }

    public function destroy(TableRestaurant $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Table supprimée.');
    }
}