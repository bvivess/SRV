<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\UserRequest;
use Exception;


class RegisteredUserController extends Controller
{
    public function store(UserRequest $request)
    {
        try {


            // Creació de l'usuari
            $user = User::create([
                'first_name'         => $request['first_name'],
                'last_name'          => $request['last_name'],
                'dni'                => $request['dni'],
                'phone'              => $request['phone'],
                'email'              => $request['email'],
                'email_verified_at'  => now(),
                'password'           => Hash::make($request['password']),
                'role_id'            => Role::where('name', 'visitant')->value('id'),
            ]);
        
            event(new Registered($user));

            $token = $user->createToken('auth_token')->plainTextToken;  // Crea el token en 'personal_acces_tokens'

            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        } catch (Exception $e) {

            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }
}