<?php

namespace App\Http\Controllers;

use App\Http\Resources\ModuleResource;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ModuleResource::collection(Module::with(['filiere', 'enseignant.user'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:100',
            'semestre' => 'required|integer',
            'filiere_id' => 'required|exists:filieres,id',
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        $module = Module::create($validatedData);

        return new ModuleResource($module->load(['filiere', 'enseignant.user']));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new ModuleResource(Module::with(['filiere', 'enseignant.user'])->findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $module = Module::findOrFail($id);

        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:100',
            'semestre' => 'sometimes|required|integer',
            'filiere_id' => 'sometimes|required|exists:filieres,id',
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        $module->update($validatedData);

        return new ModuleResource($module->load(['filiere', 'enseignant.user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Module::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
