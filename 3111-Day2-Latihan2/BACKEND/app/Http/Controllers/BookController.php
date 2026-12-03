<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PHPUnit\Framework\MockObject\Stub\ReturnStub;

class BookController extends Controller
{
    private function rules() {
        return [
            'title'         => 'required|string|max:150',
            'author'        => 'required|string|max:120',
            'year'          => 'required|integer',
            'stock'         => 'required|integer|min:0',
            'category_ids'  => 'required|array|min:1',
            'category_ids.*'=> 'exists:categories,id',
        ];
    }

    public function makeSlug($title, $ignoreId = null) {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (Book::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!='))
        ->exists()){
            $slug = $base .'-'. $i++;
        }

        return $slug;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with('categories');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
            $q->where('title','like','%'. $request->search .'%')
            ->orWhere('author','like','%'. $request->search .'%');
        });
        }

        if ($request->category) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->available_only) {
            $query->where('stock', '>', 0);
        }

        $sortBy = in_array($request->sort_by, ['title', 'year', 'stock', 'created_at']) ? $request->sort_by : 'created_at';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';

        $books = $query->orderBy($sortBy, $sortDir)->paginate($request->per_page ?? 10);

        return response()->json([
            'status' => 'success',
            'message' => 'Get all books successful',
            'data' => [
                'book' => $books->items(),
            ] ,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules());

        $book = Book::create([
            'title' => $request->title,
            'slug'  => $this->makeSlug($request->title),
            'author'=> $request->author,
            'year'  => $request->year,
            'stock' => $request->stock,
        ]);

        $book->categories()->attach($request->category_ids);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Book added successful',
            'data'      => $book->load('categories'),
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book, Request $request, string $slug)
    {
        $book = Book::with('categories')->where('slug', $slug)->first();

        if (! $book) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Not found'
            ],404);
        }

        return response()->json([
            'status' => 'success',
            'message'=> 'Get book successful',
            'data' => $book,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book, string $slug)
    {
        $book = Book::where('slug', $slug)->first();

        if (! $book)
            return response()->json([
                'status'=> 'error',
                'message'=> 'Not found',
            ], 404);

        $request->validate($this->rules());

        $data = $request->only(['title', 'author', 'year', 'stock']);

        if ($request->title !== $book->title) {
            $data['slug'] = $this->makeSlug($request->title, $book->id);
        }

        $book->update($data);
        $book->categories()->sync($request->category_ids);

        return response()->json([
            'status'=> 'success',
            'message'=> 'Book update successful',
            'data' => $book->load('categories'),
            ],200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book, string $slug)
    {
        $book = Book::where('slug', $slug)->first();

        if (! $book)
            return response()->json([
        'status'=> 'error',
        'message'=> 'Not found',
        ],404);

        $isBorrowed = $book->loanItems()
        ->whereHas('loan', function ($q) {
            $q->where('status', 'borrowed');
        })->exists();

        if ($isBorrowed) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Book is currently borrowed',
                ],409);
        }

        $book->categories()->detach();
        $book->delete();

        $book->delete();
        return response()->json([
            'status'=> 'success',
            'message'=> 'Book deleted successful',
        ], 200);
    }

    public function restock(Request $request, $slug) {
        $book = Book::where('slug',$slug)->first();

        if (! $book) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Not found',
                ],404);
        }

        $request->validate([
            'amount' => 'required|integer|min:1'
            ]);
        $book->increment('stock', $request->amount);

        return response()->json([
            'status'=> 'success',
            'message'=> 'Restock successful',
            ],200);
    }
}
