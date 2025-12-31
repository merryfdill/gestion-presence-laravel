<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFiliereRequest;
use App\Http\Requests\UpdateFiliereRequest;
use App\Http\Resources\FiliereResource;
use App\Models\Filiere;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
    {
        return FiliereResource::collection(Filiere::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFiliereRequest $request)
    {
        $filiere = Filiere::create($request->validated());

        return new FiliereResource($filiere);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new FiliereResource(Filiere::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFiliereRequest $request, string $id)
    {
        $filiere = Filiere::findOrFail($id);

        $filiere->update($request->validated());

        return new FiliereResource($filiere);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Filiere::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
