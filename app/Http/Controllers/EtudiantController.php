<?php

namespace App\Http\Controllers;

use App\Http\Resources\EtudiantResource;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return EtudiantResource::collection(Etudiant::with(['user', 'filiere'])->get());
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
            'matricule' => 'required|string|max:100|unique:etudiants',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $etudiant = DB::transaction(function () use ($validatedData) {
            $user = User::create([
                'nom' => $validatedData['nom'],
                'prenom' => $validatedData['prenom'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'etudiant',
            ]);

            $etudiant = Etudiant::create([
                'id' => $user->id,
                'matricule' => $validatedData['matricule'],
                'filiere_id' => $validatedData['filiere_id'],
            ]);

            return $etudiant;
        });

        return new EtudiantResource($etudiant->load(['user', 'filiere']));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new EtudiantResource(Etudiant::with(['user', 'filiere'])->findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $user = $etudiant->user;

        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:100',
            'prenom' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'matricule' => 'sometimes|required|string|max:100|unique:etudiants,matricule,' . $etudiant->id,
            'filiere_id' => 'sometimes|required|exists:filieres,id',
        ]);

        DB::transaction(function () use ($user, $etudiant, $validatedData) {
            $user->update($validatedData);
            $etudiant->update($validatedData);
        });

        return new EtudiantResource($etudiant->load(['user', 'filiere']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            Etudiant::findOrFail($id)->delete();
            User::findOrFail($id)->delete();
        });

        return response()->json(null, 204);
    }
}
