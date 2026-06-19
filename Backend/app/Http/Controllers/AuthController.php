<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    /**
     * Inscription
     *
     * Créez un nouveau compte utilisateur.
     *
     * @bodyParam name string required Le nom de l'utilisateur. Example: Jean Dupont
     * @bodyParam email string required L'adresse email. Example: jean@example.com
     * @bodyParam password string required Le mot de passe (min 8 caractères). Example: Password123
     * @bodyParam password_confirmation string required La confirmation du mot de passe. Example: Password123
     * @bodyParam age integer required L'âge de l'utilisateur (minimum 13 ans). Example: 25
     * @bodyParam avatar file Le fichier de l'avatar (optionnel, formats acceptés: jpeg, png, jpg, gif, svg, max 2MB).
    */
    public function register(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'age' => 'required|integer|min:13|max:35',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]
        );
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar')->store('avatars', 'public');
        } else {
            $avatar = null;
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'age' => $request->age,
            'avatar' => $avatar,
            'role' => 'user',
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'User registered with success',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return response()->json([
                'message' => 'Identifiants incorrects',
            ], 401);
        }
        // /** @var \App\Models\User $user */
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message'      => 'login with success',
            'user'         => $user,
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Logged out',
        ], 200);
    }

    // pour la gestion de profli permettant de modifier ses infos de son profil
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|required|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        if ($request->has('password')) {
            $user->password = $request->password;
        }
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatar;
        }
        $user->save();
        return response()->json([
            'message' => 'Profile updated with success',
            'user' => $user,
        ], 200);
    }
     public function forgotPassword(Request $request)
    {
        $validated= $request->validate([
            'email' => 'required|email',
        ]);

        $email = $validated['email'];
        // Envoyer un email de réinitialisation du mot de passe
        $envois = Password::sendResetLink(['email' => $email]);

        if($envois===Password::RESET_LINK_SENT){
            return response()->json(['message' => 'Email de réinitialisation envoyé avec succès.']);
        } else {
            return response()->json(['message' => 'Erreur lors de l\'envoi de l\'email de réinitialisation.'], 500);
        }

    }
    public function resetPassword(Request $request){
        $validated = $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $validated,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status===Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Mot de passe réinitialisé avec succès.']);
        } else {
            return response()->json(['message' => 'Erreur lors de la réinitialisation du mot de passe.'], 500);
        }
    }
}
