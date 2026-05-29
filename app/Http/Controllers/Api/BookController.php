<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $book = Book::query()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully.',
            'data' => $book,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $search = $validated['search'] ?? null;
        $perPage = $validated['per_page'] ?? 10;

        $query = Book::query()
            ->where('_deleted', false)
            ->when($search, static function ($q, string $term) {
                $q->where(function ($searchQuery) use ($term) {
                    $searchQuery
                        ->where('title', 'like', "%{$term}%")
                        ->orWhere('author', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('id');

        $books = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'success' => true,
            'data' => $books->items(),
            'meta' => [
                'current_page' => $books->currentPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
                'last_page' => $books->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $book = $this->findActiveBook($id);

        if (! $book) {
            return $this->notFoundResponse();
        }

        return response()->json([
            'success' => true,
            'data' => $book,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $book = $this->findActiveBook($id);

        if (! $book) {
            return $this->notFoundResponse();
        }

        $validated = $request->validate($this->rules(isUpdate: true));
        $book->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully.',
            'data' => $book->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $book = $this->findActiveBook($id);

        if (! $book) {
            return $this->notFoundResponse();
        }

        $book->update(['_deleted' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully.',
        ]);
    }

    private function rules(bool $isUpdate = false): array
    {
        return [
            'title' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'author' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'cover_image' => [$isUpdate ? 'sometimes' : 'required', 'url', 'max:2048'],
            'price' => [$isUpdate ? 'sometimes' : 'required', 'numeric', 'min:0'],
            'published_date' => [$isUpdate ? 'sometimes' : 'required', 'date'],
        ];
    }

    private function findActiveBook(int $id): ?Book
    {
        return Book::query()
            ->where('id', $id)
            ->where('_deleted', false)
            ->first();
    }

    private function notFoundResponse(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Book not found.',
        ], 404);
    }
}
