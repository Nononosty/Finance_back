<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     * Возвращает системные + личные + групповые категории текущего пользователя.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Системные категории (group_id = null, user_id = null)
        $systemCategories = Category::whereNull('group_id')->whereNull('user_id')->get();

        // Личные категории пользователя
        $personalCategories = Category::where('user_id', $userId)->get();

        // Групповые категории, если пользователь состоит в группе
        $user = \App\Models\User::find($userId);
        $groupCategories = collect();
        if ($user && $user->group_id) {
            $groupCategories = Category::where('group_id', $user->group_id)->get();
        }

        $categories = $systemCategories->merge($personalCategories)->merge($groupCategories);
        return response()->json($categories);
    }

    /**
     * Store a newly created category (personal or group).
     */
    public function store(Request $request)
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'parent_id' => 'nullable|exists:categories,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        // Если указан group_id, проверяем, что пользователь принадлежит этой группе
        if (isset($validated['group_id'])) {
            $user = \App\Models\User::find($userId);
            if (!$user || $user->group_id != $validated['group_id']) {
                return response()->json(['error' => 'You are not a member of this group'], 403);
            }
            // Создаём групповую категорию (user_id = null)
            $category = Category::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'parent_id' => $validated['parent_id'] ?? null,
                'group_id' => $validated['group_id'],
                'user_id' => null,
            ]);
        } else {
            // Личная категория
            $category = Category::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'parent_id' => $validated['parent_id'] ?? null,
                'group_id' => null,
                'user_id' => $userId,
            ]);
        }

        return response()->json($category, 201);
    }

    /**
     * Display the specified category.
     */
    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        $category = Category::findOrFail($id);

        // Проверяем доступ: системная (group_id null, user_id null), или личная (user_id == $userId), или групповая (user состоит в этой группе)
        if (
            ($category->group_id === null && $category->user_id === null) ||
            ($category->user_id === $userId) ||
            ($category->group_id !== null && \App\Models\User::where('id', $userId)->where('group_id', $category->group_id)->exists())
        ) {
            return response()->json($category);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    /**
     * Update the specified category (only if it's personal or group owned by user's group).
     */
    public function update(Request $request, $id)
    {
        $userId = $request->user()->id;
        $category = Category::findOrFail($id);

        // Нельзя изменять системные категории
        if ($category->group_id === null && $category->user_id === null) {
            return response()->json(['error' => 'System categories cannot be modified'], 403);
        }

        // Проверка прав: личная категория принадлежит пользователю
        if ($category->user_id !== null && $category->user_id !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Групповая категория: пользователь должен быть членом этой группы
        if ($category->group_id !== null) {
            $user = \App\Models\User::find($userId);
            if (!$user || $user->group_id !== $category->group_id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:income,expense',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    /**
     * Remove the specified category (only if it's personal or group owned by user's group, and not used in transactions).
     */
    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;
        $category = Category::findOrFail($id);

        // Нельзя удалять системные категории
        if ($category->group_id === null && $category->user_id === null) {
            return response()->json(['error' => 'System categories cannot be deleted'], 403);
        }

        // Проверка прав (аналогично update)
        if ($category->user_id !== null && $category->user_id !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        if ($category->group_id !== null) {
            $user = \App\Models\User::find($userId);
            if (!$user || $user->group_id !== $category->group_id) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        // Проверяем, есть ли транзакции с этой категорией
        if ($category->transactions()->exists()) {
            return response()->json(['error' => 'Cannot delete category with existing transactions'], 409);
        }

        $category->delete();
        return response()->json(null, 204);
    }
}
