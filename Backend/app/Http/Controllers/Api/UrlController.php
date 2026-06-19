<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UrlRequest;
use App\Models\Url;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {

        $query = Url::query();
        if ($request->has('search')) {
            $query->where('link', 'like', '%' . $request->search . '%');
        }
        return response()->json($query->latest()->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UrlRequest $request): JsonResponse
    {
        $link = Url::firstOrCreate([
            'link' => $request->link,
            'user_id' => auth()->id()
        ]);
        return response()->json($link, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UrlRequest $request, Url $url): JsonResponse
    {
        if ($url->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return response()->json(['erreur' => 'Action non autorisée'], 403);
        }
        $url->update([
            'link' => $request->link,
        ]);
        return response()->json($url);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Url $url): JsonResponse
    {
        if ($url->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return response()->json(['erreur' => 'Action non autorisée'], 403);
        }
        $url->delete();
        return response()->json(null, 204);
    }
}
