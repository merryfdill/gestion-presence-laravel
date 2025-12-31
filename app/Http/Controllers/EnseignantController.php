<?php

namespace App\Http\Controllers;

use App\Http\Resources\EnseignantResource;
use App\Models\Enseignant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return EnseignantResource::collection(Enseignant::with('user')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'specialite' => 'required|string|max:100',
        ]);

        $enseignant = DB::transaction(function () use ($validatedData) {
            $user = User::create([
                'nom' => $validatedData['nom'],
                'prenom' => $validatedData['prenom'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'enseignant',
            ]);

            $enseignant = Enseignant::create([
                'id' => $user->id,
                'specialite' => $validatedData['specialite'],
            ]);

            return $enseignant;
        });

        return new EnseignantResource($enseignant->load('user'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new EnseignantResource(Enseignant::with('user')->findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:100',
            'prenom' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'specialite' => 'sometimes|required|string|max:100',
        ]);

        $enseignant = Enseignant::findOrFail($id);
        $user = $enseignant->user;

        DB::transaction(function () use ($user, $enseignant, $validatedData) {
            $user->update($validatedData);
            $enseignant->update($validatedData);
        });

        return new EnseignantResource($enseignant->load('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            Enseignant::findOrFail($id)->delete();
            User::findOrFail($id)->delete();
        });

        return response()->json(null, 204);
    }
}
