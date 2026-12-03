<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Loan::with('items.book.categories');

        if ($request->user()->role('member')) {
        $query->where('user_id', $request->user()->id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $loans = $query->orderBy('id', 'desc')->paginate($request->per_page ?? 10);

        return response()->json([
            'status'    => 'success',
            'message'   => 'Get all loans successful',
            'data'      => $loans->items(),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loans_day'=> 'required|integer|between:1,14',
            'items' => 'required|array|min:1|max:5',
            'items.*.book_id' => 'required|integer|district|exists:book,id',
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
                        'message' => 'Stock not enough'
                    ]))
                };
              }
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan, $code)
    {
        $loan = $loan->where('items.book.categories')->where('code', $code)->first();

        if (!$loan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        return response()->json([
            'status'=> 'success',
            'message'=> 'Get all loans successful',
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
}
