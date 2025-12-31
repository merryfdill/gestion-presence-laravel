<?php

namespace App\Http\Controllers;

use App\Http\Resources\AdministrateurResource;
use App\Models\Administrateur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdministrateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return AdministrateurResource::collection(Administrateur::with('user')->get());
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
        ]);

        $administrateur = DB::transaction(function () use ($validatedData) {
            $user = User::create([
                'nom' => $validatedData['nom'],
                'prenom' => $validatedData['prenom'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'administrateur',
            ]);

            $administrateur = Administrateur::create([
                'id' => $user->id,
            ]);

            return $administrateur;
        });

        return new AdministrateurResource($administrateur->load('user'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new AdministrateurResource(Administrateur::with('user')->findOrFail($id));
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
        ]);

        $administrateur = Administrateur::findOrFail($id);
        $user = $administrateur->user;

        $user->update($validatedData);

        return new AdministrateurResource($administrateur->load('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            Administrateur::findOrFail($id)->delete();
            User::findOrFail($id)->delete();
        });

        return response()->json(null, 204);
    }
}
