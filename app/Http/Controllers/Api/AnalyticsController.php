<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    // 1. Сравнение план vs факт
    public function planVsFact(Request $request)
    {
        $userId = $request->user()->id;
        $scope = $request->get('scope', 'personal');
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        // Транзакции
        if ($scope === 'personal') {
            $transactions = Transaction::where('user_id', $userId)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('type', 'expense')
                ->get();
        } else {
            $user = User::find($userId);
            if (!$user->group_id) return response()->json(['error' => 'User not in group'], 400);
            $userIds = User::where('group_id', $user->group_id)->pluck('id');
            $transactions = Transaction::whereIn('user_id', $userIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('type', 'expense')
                ->get();
        }

        // Бюджеты
        if ($scope === 'personal') {
            $budgets = Budget::where('user_id', $userId)
                ->where('start_date', '<=', $endDate)
                ->where(fn($q) => $q->where('end_date', '>=', $startDate)->orWhereNull('end_date'))
                ->get();
        } else {
            $user = User::find($userId);
            $budgets = Budget::where('group_id', $user->group_id)
                ->where('start_date', '<=', $endDate)
                ->where(fn($q) => $q->where('end_date', '>=', $startDate)->orWhereNull('end_date'))
                ->get();
        }

        $factByCategory = $transactions->groupBy('category_id')->map->sum('amount');
        $planByCategory = $budgets->pluck('amount_limit', 'category_id');

        $categories = Category::whereIn('id', array_merge($factByCategory->keys()->toArray(), $planByCategory->keys()->toArray()))->get()->keyBy('id');
        $result = [];
        foreach ($planByCategory as $catId => $limit) {
            $fact = $factByCategory[$catId] ?? 0;
            $result[] = [
                'category' => $categories[$catId]->name ?? 'Unknown',
                'plan' => (float)$limit,
                'fact' => (float)$fact,
                'deviation' => (float)($fact - $limit),
                'percent' => $limit > 0 ? round(($fact / $limit) * 100, 1) : 0,
            ];
        }
        foreach ($factByCategory as $catId => $fact) {
            if (!isset($planByCategory[$catId])) {
                $result[] = [
                    'category' => $categories[$catId]->name ?? 'Unknown',
                    'plan' => 0,
                    'fact' => (float)$fact,
                    'deviation' => (float)$fact,
                    'percent' => 0,
                ];
            }
        }

        $totalIncome = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('type', 'income')
            ->sum('amount');
        $totalExpense = $transactions->sum('amount');
        $savings = $totalIncome - $totalExpense;
        $recommendation = $totalIncome > 0
            ? (($totalExpense > 0.7 * $totalIncome) ? "Рекомендуем сократить расходы до 70% от дохода." : "Вы хорошо укладываетесь в бюджет.")
            : "Нет доходов за период.";

        return response()->json([
            'plan_vs_fact' => $result,
            'total_income' => (float)$totalIncome,
            'total_expense' => (float)$totalExpense,
            'savings' => (float)$savings,
            'recommendation' => $recommendation,
        ]);
    }

    // 2. Аналитика 50/30/20
    public function fiftyThirtyTwenty(Request $request)
    {
        $userId = $request->user()->id;
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $totalIncome = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('type', 'income')
            ->sum('amount');

        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('type', 'expense')
            ->get();

        $necessaryCategories = ['Продукты', 'Коммунальные платежи', 'Транспорт', 'Здоровье', 'Связь и интернет'];
        $funCategories = ['Развлечения', 'Кафе и рестораны', 'Подарки', 'Красота'];

        $necessary = $transactions->filter(fn($t) => in_array($t->category->name, $necessaryCategories))->sum('amount');
        $fun = $transactions->filter(fn($t) => in_array($t->category->name, $funCategories))->sum('amount');
        $savings = $totalIncome - $necessary - $fun;

        $targetNecessary = $totalIncome * 0.5;
        $targetFun = $totalIncome * 0.3;
        $targetSavings = $totalIncome * 0.2;

        $recommendation = '';
        if ($necessary > $targetNecessary) $recommendation .= "Обязательные расходы превышают 50% дохода. ";
        if ($fun > $targetFun) $recommendation .= "Развлечения превышают 30% дохода. ";
        if ($savings < $targetSavings) $recommendation .= "Сбережения ниже рекомендуемых 20%. ";
        if (!$recommendation) $recommendation = "Отличное распределение бюджета!";

        return response()->json([
            'total_income' => (float)$totalIncome,
            'necessary' => (float)$necessary,
            'fun' => (float)$fun,
            'savings' => (float)$savings,
            'target_necessary' => (float)$targetNecessary,
            'target_fun' => (float)$targetFun,
            'target_savings' => (float)$targetSavings,
            'recommendation' => $recommendation,
        ]);
    }
}
