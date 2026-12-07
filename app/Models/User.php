<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'level',
    ];

    /**
     * Booted function untuk memastikan konsistensi level dan role.
     */
    protected static function booted()
    {
        static::saving(function ($user) {
            if (!empty($user->level) && empty($user->role)) {
                $user->role = $user->level;
            } elseif (!empty($user->role) && empty($user->level)) {
                $user->level = $user->role;
            } elseif ($user->isDirty('level')) {
                $user->role = $user->level;
            } elseif ($user->isDirty('role')) {
                $user->level = $user->role;
            }
        });
    }

    /**
     * Cek apakah pengguna memiliki hak akses Administrator
     */
    public function isAdmin(): bool
    {
        return ($this->level === 'admin' || $this->role === 'admin');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
