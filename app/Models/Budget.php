<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'group_id', 'category_id', 'amount_limit',
        'period', 'start_date', 'end_date'
    ];

    // Пользователь (если личный лимит)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Группа (если групповой лимит)
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Категория
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
