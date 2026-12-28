<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\Role;
use App\Http\Requests\UserRequest;

class RegisteredUserController extends Controller
{
    public function store(UserRequest $request)
    {
        $user = User::create([
                'first_name' => $request->firstname,
                'last_name' => $request->lastname,
                'email' => $request->email,
                'dni' => $request->dni,
                'phone' => $request->phone,
                'status' => 'y',
                'email_verified_at' => now(),
                'password' => Hash::make($request->password),
                'role_id' => Role::where('name', 'visitant')->value('id'),
        ]);
       
        event(new Registered($user));

        $token = $user->createToken('auth_token')->plainTextToken;  // Crea el token en 'personal_acces_tokens'

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }
}
