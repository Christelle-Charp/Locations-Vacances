<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PropertyController extends Controller
{

    use AuthorizesRequests, ValidatesRequests;


    /**
     * Display a listing of the resource.
     * Role: Afficher toutes les proprietes
     */
    public function index()
    {
        //Gérer dans le composant Livewire
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('properties.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'image' => 'nullable|url|max:255',
            'description' => 'required|string|max:2000',

        ]);

        $validated['user_id'] = Auth::id();

        Property::create($validated);

        return redirect()->route('dashboard')->with('success', 'Propriété créée avec succès.');

    }

    /**
     * Display the specified resource.
     * 
     */
    public function show(Property $property)
    {
       // Gérer dans le composant Livewire

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        $this->authorize('update', $property); // si tu veux vérifier que c'est bien le propriétaire
        return view('properties.edit', compact('property'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        $this->authorize('update', $property);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'image' => 'nullable|url|max:255',
            'description' => 'required|string|max:2000',
        ]);

        $property->update($validated);

        return redirect()->route('dashboard')->with('success', 'Propriété mise à jour.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);
        $property->delete();

        return redirect()->route('dashboard')->with('success', 'Propriété supprimée.');

    }


}
