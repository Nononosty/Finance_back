<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'owner_id', 'invite_token'];

    // Владелец группы
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Все участники группы
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Групповые транзакции
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Групповые бюджеты
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    // Групповые цели
    public function goals()
    {
        return $this->hasMany(Goal::class);
    }
}
