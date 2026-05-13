<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'status' => ['sometimes', 'string', 'in:draft,active,sold,archived'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'location' => ['sometimes', 'string', 'max:255'],
            'min_price' => ['sometimes', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'numeric', 'min:0', 'gte:min_price'],
        ]);

        $perPage = (int) ($validated['per_page'] ?? 15);

        $posts = Post::query()
            ->with(['category', 'user', 'photos'])
            ->when(isset($validated['status']), function ($query) use ($validated) {
                $query->where('status', $validated['status']);
            })
            ->when(isset($validated['category_id']), function ($query) use ($validated) {
                $query->where('category_id', $validated['category_id']);
            })
            ->when(isset($validated['location']), function ($query) use ($validated) {
                $query->where('location', 'like', '%' . $validated['location'] . '%');
            })
            ->when(isset($validated['min_price']), function ($query) use ($validated) {
                $query->where('price', '>=', $validated['min_price']);
            })
            ->when(isset($validated['max_price']), function ($query) use ($validated) {
                $query->where('price', '<=', $validated['max_price']);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Post::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'location' => ['required', 'string', 'max:255'],
            'condition' => ['sometimes', 'string', 'in:new,used'],
            'status' => ['sometimes', 'string', 'in:draft,active,sold,archived'],
            'stars' => ['sometimes', 'integer', 'min:0', 'max:5'],
            'views' => ['sometimes', 'integer', 'min:0'],
            'phone' => ['nullable', 'string', 'max:20'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['title']);
        $validated['user_id'] = (int) $request->user()->id;

        $post = Post::create($validated);

        return response()->json($post->load(['category', 'user', 'photos']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): JsonResponse
    {
        return response()->json($post->load(['category', 'user', 'photos']));
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'location' => ['sometimes', 'string', 'max:255'],
            'condition' => ['sometimes', 'string', 'in:new,used'],
            'status' => ['sometimes', 'string', 'in:draft,active,sold,archived'],
            'stars' => ['sometimes', 'integer', 'min:0', 'max:5'],
            'views' => ['sometimes', 'integer', 'min:0'],
            'phone' => ['nullable', 'string', 'max:20'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        if (isset($validated['title']) && $validated['title'] !== $post->title) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $post->id);
        }

        $post->update($validated);

        return response()->json($post->fresh()->load(['category', 'user', 'photos']));
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignorePostId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Post::query()
                ->when($ignorePostId, fn ($query) => $query->where('id', '!=', $ignorePostId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
