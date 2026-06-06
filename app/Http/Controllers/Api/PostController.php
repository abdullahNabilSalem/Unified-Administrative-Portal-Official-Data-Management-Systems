<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        $perPage = min((int) $request->query('per_page', 10), 50);
        $posts = Post::latest()->paginate($perPage);

        return $this->successResponse(
            PostResource::collection($posts),
            "Posts retrieved successfully",
            200
        );
    }
    public function show(int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->notFound("Post not found");
        }

        return $this->successResponse(
            new PostResource($post),
            "Success",
            200
        );
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                null,
                $validator->errors(),
                422
            );
        }

        $post = Post::create($request->all());

        return $this->successResponse(
            new PostResource($post),
            "Post created successfully",
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->notFound("Post not found");
        }

        $validator = Validator::make($request->only(['title', 'body']), [
            'title' => 'sometimes|required|string|max:255',
            'body' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                null,
                $validator->errors(),
                422
            );
        }

        $validated = $validator->validated();

        if (empty($validated)) {
            return $this->errorResponse(
                null,
                'No data provided for update',
                422
            );
        }

        $post->fill($validated);

        if (!$post->isDirty()) {
            return $this->errorResponse(
                null,
                'No changes detected',
                422
            );
        }

        $post->save();

        return $this->successResponse(
            new PostResource($post),
            "Post updated successfully",
            200
        );
    }

    public function destroy(int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->notFound("Post not found");
        }

        $post->delete();

        return $this->successResponse(
            null,
            "Post deleted successfully",
            200
        );
    }
}
