<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'book'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Get all transactions',
            'data' => $transactions,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        $book = Book::find($request->book_id);

        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok buku tidak mencukupi!',
            ], 400);
        }

        $totalAmount = $book->price * $request->quantity;
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $transaction = DB::transaction(function () use ($request, $book, $orderNumber, $totalAmount) {
            $book->decrement('stock', $request->quantity);

            return Transaction::create([
                'order_number' => $orderNumber,
                'customer_id' => $request->user()->id,
                'book_id' => $book->id,
                'total_amount' => $totalAmount,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully!',
            'data' => $transaction->load(['customer', 'book']),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $transaction = Transaction::with(['customer', 'book'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($request->user()->role === 'customer' && $transaction->customer_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: Anda tidak memiliki akses ke transaksi ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail transaction',
            'data' => $transaction,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($request->user()->role === 'customer' && $transaction->customer_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: Anda tidak memiliki akses ke transaksi ini.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        $oldBook = Book::find($transaction->book_id);
        $newBook = Book::find($request->book_id);

        $oldQuantity = ($oldBook && $oldBook->price > 0)
            ? intdiv($transaction->total_amount, $oldBook->price)
            : 0;

        $availableStock = $newBook->stock + ($oldBook && $oldBook->id === $newBook->id ? $oldQuantity : 0);

        if ($availableStock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok buku tidak mencukupi!',
            ], 400);
        }

        $totalAmount = $newBook->price * $request->quantity;

        DB::transaction(function () use ($transaction, $oldBook, $newBook, $oldQuantity, $request, $totalAmount) {
            if ($oldBook && $oldQuantity > 0) {
                $oldBook->increment('stock', $oldQuantity);
            }

            $newBook->decrement('stock', $request->quantity);

            $transaction->update([
                'book_id' => $newBook->id,
                'total_amount' => $totalAmount,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaction updated successfully!',
            'data' => $transaction->fresh()->load(['customer', 'book']),
        ], 200);
    }

    public function destroy(string $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully!',
        ], 200);
    }
}
