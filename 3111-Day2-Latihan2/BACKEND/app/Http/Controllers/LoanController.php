<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Loan::with('items.book.categories');

        if ($request->user()->role === 'member') {
        $query->where('user_id', $request->user()->id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $perPage = max(1, min((int) $request->input('per_page', 10), 50));
        $loans = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Get all loans successful',
            'data'      => $loans->items(),
            'meta'      => [
                'current_page' => $loans->currentPage(),
                'last_page' => $loans->lastPage(),
                'per_page' => $loans->perPage(),
                'total' => $loans->total(),
            ],
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_days'=> 'required|integer|between:1,14',
            'items' => 'required|array|min:1|max:5',
            'items.*.book_id' => 'required|integer|distinct|exists:books,id',
            'items.*.qty' => 'required|integer|min:1|max:3',
        ]);

        $user = $request->user();

        $active = Loan::where('user_id', $user->id)->where('status', 'borrowed')->count();
        if ($active >=3){
            return response()->json([
                'status'=> 'error',
                'message' => 'Maximum 3 active loans'
            ], 409);
        }

        $loan = DB::transaction(function () use ($request, $user) {
            $loan = Loan::create([
                'code' => $this->generateCode(),
                'user_id' => $user->id,
                'status' => 'borrowed',
                'loan_days' => $request->loan_days,
                'borrowed_at' => now(),
                'due_at' => now()->addDay($request->loan_days),
                'fine' => 0,
              ]);

              foreach ($request->items as $item) {
                $book = Book::lockForUpdate()->find($item['book_id']);

                if ($book->stock < $item['qty']) {
                    throw new HttpResponseException(response()->json([
                        'status' => 'error',
                        'message' => 'Stock not enough: ' . $book->title,
                    ], 409));
                };

                $book->decrement('stock', $item['qty']);

                $loan->items()->create([
                    'book_id' => $book->id,
                    'qty' => $item['qty'],
                ]);
              }

              return $loan;
        });

        return response()->json([
            'status'=> 'success',
            'message'=> 'Loan created successful',
            'data' => $loan->load('items.book.categories'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $code)
    {
        $loan = Loan::with('items.book.categories')->where('code', $code)->first();

        if (!$loan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        Gate::authorize('view', $loan);

        return response()->json([
            'status'=> 'success',
            'message'=> 'Get loan successful',
            'data'=> $loan
            ],200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Loan $loan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        //
    }

    public function returnBook(string $code) {
        $loan = Loan::with('items')->where('code', $code)->first();

        if (!$loan) {
            return response()->json([
                'status' => 'error',
                'message'=> 'not found',
                ],404);
        }

        if ($loan->status === 'returned') {
            return response()->json([
                'status'=> 'error',
                'message'=> 'Loan already returned',
                ],409);
        }

        DB::transaction(function () use ($loan) {
            $daysLate = max(0, (int) $loan->due_at->copy()->startOfDay()->diffInDays(now()->startOfDay()));
            $totalQty = $loan->items->sum('qty');

            foreach ($loan->items as $item) {
                Book::where('id', $item->book_id)->increment('stock', $item->qty);
            }

            $loan->update([
                'status' => 'returned',
                'returned_at' => now(),
                'fine' => $totalQty * $daysLate * 1000,
                ]);
        });

        return response()->json([
            'status' => 'success',
            'message'=> 'Loan returned successful',
            'data' => $loan->fresh('items.book'),
            ],200);
    }

    public function summary(){
        $perStatus = Loan::select('status', DB::raw('COUNT(*) as total'))
        ->groupBy('status')
        ->pluck('total', 'status');

        $tobBooks = DB::table('loan_items')
        ->join('books', 'books.id', '=', 'loan_items.book_id')
        ->select('books.id', 'books.title', DB::raw('SUM(loan_items.qty) as total_borrowed'))
        ->groupBy('books.id', 'books.title')
        ->orderByDesc('total_borrowed')
        ->limit(5)
        ->get();

        return response()->json([
            'status'=> 'success',
            'message' => 'Get summary successful',
            'data'=> [
                'loans_by_status' => $perStatus,
                'top_books'=> $tobBooks,
                'total_fine' => (int) Loan::sum('fine'),
            ],
        ], 200);
    }

    private function generateCode(){
        $prefix = 'LN-' . now()->format('Ymd') . '-';

        $last = Loan::where('code', 'like', $prefix . '%')
        ->orderBy('code', 'desc')
        ->value('code');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;


        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
