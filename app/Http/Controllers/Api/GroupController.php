<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $groups = Group::where('owner_id', $userId)
            ->orWhereHas('users', fn($q) => $q->where('id', $userId))
            ->get();
        return response()->json($groups);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        $validated = $request->validate(['name' => 'required|string|max:255']);
        $group = Group::create([
            'name' => $validated['name'],
            'owner_id' => $userId,
            'invite_token' => uniqid(),
        ]);
        // Добавляем создателя в группу
        User::where('id', $userId)->update(['group_id' => $group->id]);
        return response()->json($group, 201);
    }

    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $group = Group::where('owner_id', $userId)->findOrFail($id);
        return response()->json($group);
    }

    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $group = Group::where('owner_id', $userId)->findOrFail($id);
        $validated = $request->validate(['name' => 'string|max:255']);
        $group->update($validated);
        return response()->json($group);
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $group = Group::where('owner_id', $userId)->findOrFail($id);
        $group->delete(); // каскадное удаление пользователей из группы (их group_id станет null)
        return response()->json(null, 204);
    }

    // Пригласить пользователя по email
    public function invite(Request $request, $groupId)
    {
        $userId = $request->user()->id;
        $group = Group::where('owner_id', $userId)->findOrFail($groupId);
        $request->validate(['email' => 'required|email|exists:users,email']);
        $user = User::where('email', $request->email)->first();
        if ($user->group_id) {
            return response()->json(['error' => 'User already in another group'], 422);
        }
        $user->group_id = $group->id;
        $user->save();
        return response()->json(['message' => 'User added to group']);
    }
}
