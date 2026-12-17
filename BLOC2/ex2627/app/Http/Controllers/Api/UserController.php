<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\UserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(["categories"])->get(); 
        return UserResource::collection($users)->additional(['meta' => 'Usuari mostrat correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('categories');
        return (new UserResource($user))->additional(['meta' => 'Usuari mostrat correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        // SENSE FUNCIONALITAT, ja que la creació d'usuaris es fa amb el registre
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if ($user->status !== 'y') {
            // abort(404, 'Usuari no disponible');
            return response()->json(['message' => 'Usuari no disponible'], 404);
        }
        $user->update($request->all());
        return (new UserResource($user))->additional(['meta' => 'Usuari modificat correctament']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->status !== 'y') {
            // abort(404, 'Usuari no disponible');
            return response()->json(['message' => 'Usuari no disponible'], 404);
        }
        $user->status = 'n';
        $user->save();
        $user->load('categories');
        return (new UserResource($user))->additional(['meta' => 'Usuari eliminat correctament']);
    }
}
