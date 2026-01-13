<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthorStoreRequest;
use App\Http\Requests\AuthorUpdateRequest;
use App\Http\Resources\AuthorCollectionResource;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthorController extends Controller
{
    public function store(AuthorStoreRequest $request): JsonResponse
    {
        $user = User::query()->first();

        $data = array_merge($request->validated(), ['user_id' => $user->id]);
        $author = Author::query()->create($data);

        return response()->json(
            ['data' => $author, 'message' => 'Author created successfully!'],
            Response::HTTP_CREATED
        );
    }

    public function update(AuthorUpdateRequest $request, Author $author): AuthorResource
    {
        $author->update($request->validated());

        return AuthorResource::make($author);
    }

    public function destroy(Author $author): JsonResponse
    {
        $author->delete();

        return response()->json(
            ['message' => 'Author deleted successfully!'],
            Response::HTTP_OK
        );
    }

    public function show(Author $author): AuthorResource
    {
        return AuthorResource::make($author);
    }

    public function index()
    {
        $authors = Author::query()->paginate(10);

        return AuthorCollectionResource::collection($authors);
    }
}
