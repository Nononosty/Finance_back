<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'amount', 'type', 'description',
        'date', 'is_planned', 'group_id'
    ];

    // Пользователь, совершивший операцию
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Категория операции
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Группа (если операция общая)
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
