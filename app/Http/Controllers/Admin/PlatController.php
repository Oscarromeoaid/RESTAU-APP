<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plat;
use App\Models\TypePlat;
use App\Models\Jour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatController extends Controller
{
    public function index()
    {
        $plats = Plat::with(['typePlat', 'jours'])->latest()->paginate(10);
        return view('admin.plats.index', compact('plats'));
    }

    public function create()
    {
        $typePlats = TypePlat::orderBy('ordre_affichage')->get();
        $jours     = Jour::orderBy('ordre')->get();
        return view('admin.plats.create', compact('typePlats', 'jours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'prix'         => 'required|numeric|min:0',
            'type_plats_id'=> 'required|exists:type_plats,id',
            'image'        => 'nullable|image|max:2048',
            'est_permanent'=> 'boolean',
            'jours'        => 'array',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('plats', 'public');
        }

        $plat = Plat::create([
            'nom'           => $request->nom,
            'description'   => $request->description,
            'ingredients'   => $request->ingredients,
            'prix'          => $request->prix,
            'image'         => $imagePath,
            'est_permanent' => $request->boolean('est_permanent'),
            'type_plats_id' => $request->type_plats_id,
        ]);

        if (!$plat->est_permanent && $request->has('jours')) {
            $plat->jours()->sync($request->jours);
        }

        return redirect()->route('admin.plats.index')->with('success', 'Plat créé avec succès.');
    }

    public function edit(Plat $plat)
    {
        $typePlats = TypePlat::orderBy('ordre_affichage')->get();
        $jours     = Jour::orderBy('ordre')->get();
        return view('admin.plats.edit', compact('plat', 'typePlats', 'jours'));
    }

    public function update(Request $request, Plat $plat)
    {
        $request->validate([
            'nom'           => 'required|string|max:255',
            'prix'          => 'required|numeric|min:0',
            'type_plats_id' => 'required|exists:type_plats,id',
            'image'         => 'nullable|image|max:2048',
        ]);

        $imagePath = $plat->image;
        if ($request->hasFile('image')) {
            if ($plat->image) Storage::disk('public')->delete($plat->image);
            $imagePath = $request->file('image')->store('plats', 'public');
        }

        $plat->update([
            'nom'           => $request->nom,
            'description'   => $request->description,
            'ingredients'   => $request->ingredients,
            'prix'          => $request->prix,
            'image'         => $imagePath,
            'est_permanent' => $request->boolean('est_permanent'),
            'type_plats_id' => $request->type_plats_id,
        ]);

        if (!$plat->est_permanent) {
            $plat->jours()->sync($request->jours ?? []);
        } else {
            $plat->jours()->detach();
        }

        return redirect()->route('admin.plats.index')->with('success', 'Plat modifié avec succès.');
    }

    public function destroy(Plat $plat)
    {
        if ($plat->image) Storage::disk('public')->delete($plat->image);
        $plat->delete();
        return redirect()->route('admin.plats.index')->with('success', 'Plat supprimé.');
    }
}