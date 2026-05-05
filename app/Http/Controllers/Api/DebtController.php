<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $debts = Debt::where('user_id', $userId)->get();
        return response()->json($debts);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        $validated = $request->validate([
            'type' => 'required|in:owed_to_me,i_owe',
            'person_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);
        $debt = Debt::create(array_merge($validated, ['user_id' => $userId]));
        return response()->json($debt, 201);
    }

    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $debt = Debt::where('user_id', $userId)->findOrFail($id);
        return response()->json($debt);
    }

    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $debt = Debt::where('user_id', $userId)->findOrFail($id);
        $validated = $request->validate([
            'type' => 'sometimes|in:owed_to_me,i_owe',
            'person_name' => 'sometimes|string|max:255',
            'amount' => 'numeric|min:0.01',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
            'is_repaid' => 'boolean',
        ]);
        $debt->update($validated);
        return response()->json($debt);
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $debt = Debt::where('user_id', $userId)->findOrFail($id);
        $debt->delete();
        return response()->json(null, 204);
    }
}
