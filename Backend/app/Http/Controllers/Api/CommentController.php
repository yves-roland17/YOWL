<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Url;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $comments = Comment::with(['url:id,link','user:id,name,avatar','comments.user:id,name,avatar'])
        ->withCount(['comments','likes'])
        ->whereNull('parent_id')
        ->latest()
        ->paginate(5);
        return response()->json($comments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request): JsonResponse
    {
        if ($request->parent_id) {
            $parent = Comment::findOrFail($request->parent_id);
            $url_id = $parent->url_id;
        }else {
            $link = Url::firstOrCreate([
                'link' => $request->link,
                'user_id' => auth()->id(),
            ]);
            $url_id = $link->id;
        }

        $comment = Comment::create([
            'title' => $request->title ?? "",
            'content' => $request->content,
            'user_id' => auth()->id(),
            'url_id' => $url_id,
            'parent_id' => $request->parent_id ?? null,
        ]);
        $comment->load(['user:id,name,avatar', 'url:id,link']);
        $comment->loadCount(['comments', 'likes']);

        return response()->json($comment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment): JsonResponse
    {   $comment->load('url');
        return response()->json($comment);
    }

    //tous les commentaires d'un user
    public function userComments(): JsonResponse
    {
        $comments = Comment::with(['url','comments','likes'])
        ->where('user_id',auth()->id())
        ->whereNull('parent_id')
        ->latest()
        ->paginate(6);
        return response()->json($comments);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentRequest $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }
        $comment->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        $comment->load('url');

        return response()->json($comment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment): JsonResponse
    {
        if ($comment->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }
        $comment->delete();
        return response()->json(null, 204);
    }
}
