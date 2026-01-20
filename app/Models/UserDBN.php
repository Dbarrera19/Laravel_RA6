<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Database\Factories\UserFactoryDBN;

class UserDBN extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'username',
        'role',
        'active',
        'email',
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'active' => 'boolean',
    ];

    public function posts()
    {
        return $this->hasMany(PostDBN::class, 'user_id');
    }

    protected static function newFactory()
    {
        return UserFactoryDBN::new();
    }
}
