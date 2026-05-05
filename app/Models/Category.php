<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'parent_id', 'group_id', 'user_id'];

    // Родительская категория
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Дочерние категории
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Транзакции, использующие эту категорию
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Бюджеты для этой категории
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }
}
