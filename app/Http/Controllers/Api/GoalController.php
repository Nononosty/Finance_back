<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Goal;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $goals = Goal::where('user_id', $userId)
            ->orWhereIn('group_id', function($q) use ($userId) {
                $q->select('group_id')->from('users')->where('id', $userId)->whereNotNull('group_id');
            })
            ->get();
        return response()->json($goals);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:0.01',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline_date' => 'required|date|after:today',
            'group_id' => 'nullable|exists:groups,id',
        ]);
        $goal = Goal::create(array_merge($validated, ['user_id' => $userId, 'current_amount' => $validated['current_amount'] ?? 0]));
        return response()->json($goal, 201);
    }

    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $goal = Goal::where('user_id', $userId)->findOrFail($id);
        return response()->json($goal);
    }

    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $goal = Goal::where('user_id', $userId)->findOrFail($id);
        $validated = $request->validate([
            'name' => 'string|max:255',
            'target_amount' => 'numeric|min:0.01',
            'deadline_date' => 'date|after:today',
        ]);
        $goal->update($validated);
        return response()->json($goal);
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $goal = Goal::where('user_id', $userId)->findOrFail($id);
        $goal->delete();
        return response()->json(null, 204);
    }

    // Пополнение цели
    public function addMoney(Request $request, $id)
    {
        $userId = $request->user()->id;
        $request->validate(['amount' => 'required|numeric|min:0.01']);
        $goal = Goal::where('user_id', $userId)->findOrFail($id);
        $goal->increment('current_amount', $request->amount);
        return response()->json($goal);
    }
}
