<?php

namespace App\Models;

use App\Enums\EmployeeRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'employee_id',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => EmployeeRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isDeveloper(): bool
    {
        return $this->role === EmployeeRole::DEVELOPER;
    }

    public function isOwner(): bool
    {
        return $this->role === EmployeeRole::OWNER;
    }

    public function isCashier(): bool
    {
        return $this->role === EmployeeRole::CASHIER;
    }

    public function isBarber(): bool
    {
        return $this->role === EmployeeRole::BARBER;
    }
}
