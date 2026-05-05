<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'last_name', 'middle_name', 'group_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Связь: пользователь принадлежит группе (может быть null)
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Связь: у пользователя много транзакций
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Связь: личные бюджеты
    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    // Связь: личные цели
    public function goals()
    {
        return $this->hasMany(Goal::class);
    }

    // Связь: долги
    public function debts()
    {
        return $this->hasMany(Debt::class);
    }
}
