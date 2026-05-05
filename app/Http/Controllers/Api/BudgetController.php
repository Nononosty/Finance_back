<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        // личные + групповые (если пользователь в группе)
        $budgets = Budget::where('user_id', $userId)
            ->orWhereIn('group_id', function($q) use ($userId) {
                $q->select('group_id')->from('users')->where('id', $userId)->whereNotNull('group_id');
            })
            ->get();
        return response()->json($budgets);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount_limit' => 'required|numeric|min:0',
            'period' => 'required|in:weekly,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'group_id' => 'nullable|exists:groups,id',
        ]);
        $budget = Budget::create(array_merge($validated, ['user_id' => $userId]));
        return response()->json($budget, 201);
    }

    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $budget = Budget::where('user_id', $userId)->findOrFail($id);
        return response()->json($budget);
    }

    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $budget = Budget::where('user_id', $userId)->findOrFail($id);
        $validated = $request->validate([
            'amount_limit' => 'numeric|min:0',
            'period' => 'in:weekly,monthly,yearly',
            'start_date' => 'date',
            'end_date' => 'nullable|date|after:start_date',
        ]);
        $budget->update($validated);
        return response()->json($budget);
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $budget = Budget::where('user_id', $userId)->findOrFail($id);
        $budget->delete();
        return response()->json(null, 204);
    }
}
