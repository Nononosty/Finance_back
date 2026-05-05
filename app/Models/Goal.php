<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'user_id', 'group_id', 'target_amount',
        'current_amount', 'deadline_date'
    ];

    // Личная цель
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Групповая цель
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
