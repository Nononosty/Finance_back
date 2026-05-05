<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'person_name', 'amount',
        'due_date', 'is_repaid', 'description'
    ];

    // Пользователь, которому принадлежит долг
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
