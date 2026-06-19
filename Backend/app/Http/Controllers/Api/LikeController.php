<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{

    public function toggle(Request $request): JsonResponse
    {
        $like = Like::where([
            'user_id' => auth()->id(),
            'comment_id' => $request->comment_id
        ])->first();

        if ($like) {
            $like->delete();
            return response()->json([
                'liked' => false
            ]);
        }

        Like::create([
            'user_id' => auth()->id(),
            'comment_id' => $request->comment_id
        ]);

        return response()->json([
            'liked' => true
        ], 201);
    }

}
