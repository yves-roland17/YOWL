<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {

        return response()->json([
            'users' => User::all(),
        ], 200);
    }
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }
        $user->delete();
        return response()->json([
            'message' => 'Utilisateur supprimé avec succès',
        ], 200);
    }
    public function updateRole(Request $request,$id){
        $request->validate([
            'role' => 'required|in:user,admin',
        ]);
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }
        $user->role = $request->role;
        $user->save();
        return response()->json([
            'message' => 'Rôle de l\'utilisateur mis à jour avec succès',
            'user' => $user,
        ], 200);
    }
}
