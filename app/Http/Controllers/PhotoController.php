<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        $photos = Photo::query()
            ->with('post')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($photos);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Photo::class);

        $validated = $request->validate([
            'post_id' => ['required', 'integer', 'exists:posts,id'],
            'path' => ['required', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $post = Post::query()->findOrFail($validated['post_id']);

        if ((int) $request->user()->id !== (int) $post->user_id) {
            return response()->json([
                'message' => 'You can only add photos to your own posts.',
            ], 403);
        }

        $photo = Photo::create($validated);

        return response()->json($photo->load('post'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Photo $photo): JsonResponse
    {
        return response()->json($photo->load('post'));
    }

    public function update(Request $request, Photo $photo): JsonResponse
    {
        $this->authorize('update', $photo);

        $validated = $request->validate([
            'post_id' => ['sometimes', 'integer', 'exists:posts,id'],
            'path' => ['sometimes', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        if (isset($validated['post_id'])) {
            $targetPost = Post::query()->findOrFail($validated['post_id']);

            if ((int) $request->user()->id !== (int) $targetPost->user_id) {
                return response()->json([
                    'message' => 'You can only move photos to your own posts.',
                ], 403);
            }
        }

        $photo->update($validated);

        return response()->json($photo->fresh()->load('post'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Photo $photo): JsonResponse
    {
        $this->authorize('delete', $photo);

        $photo->delete();

        return response()->json([
            'message' => 'Photo deleted successfully',
        ]);
    }
}
