<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 🔥 PRIMARY KEY BUKAN ID
    protected $primaryKey = 'npm';
    public $incrementing = false; // karena bukan auto increment
    protected $keyType = 'int';

    // 🔥 KOLOM YANG BOLEH DIISI
    protected $fillable = [
        'npm',
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
    ];

    /**
     * Casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

 // 🔗 RELASI KE LOAN
public function loans()
{
    return $this->hasMany(Loan::class, 'user_npm', 'npm');
}
}