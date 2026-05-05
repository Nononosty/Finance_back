<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    // GET /api/transactions
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $transactions = Transaction::where('user_id', $userId)->get();
        return response()->json($transactions);
    }

    // POST /api/transactions
    public function store(Request $request)
    {
        Log::info('Transaction store called', $request->all());
        $userId = $request->user()->id;

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:income,expense',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'is_planned' => 'boolean',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $transaction = Transaction::create(array_merge($validated, ['user_id' => $userId]));

        return response()->json($transaction, 201);
    }

    // GET /api/transactions/{id}
    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $transaction = Transaction::where('user_id', $userId)->findOrFail($id);
        return response()->json($transaction);
    }

    // PUT/PATCH /api/transactions/{id}
    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $transaction = Transaction::where('user_id', $userId)->findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'exists:categories,id',
            'amount' => 'numeric|min:0.01',
            'type' => 'in:income,expense',
            'date' => 'date',
            'description' => 'nullable|string',
            'is_planned' => 'boolean',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $transaction->update($validated);
        return response()->json($transaction);
    }

    // DELETE /api/transactions/{id}
    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $transaction = Transaction::where('user_id', $userId)->findOrFail($id);
        $transaction->delete();
        return response()->json(null, 204);
    }
}
