<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class Hr extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'hrs';

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Automatically hash passwords when setting them.
     *
     * If a hashed value is provided (e.g. from a seeder using bcrypt()), store it as-is
     * to avoid double-hashing. Otherwise hash plain text passwords with the
     * configured hasher (bcrypt by default).
     */
    public function setPasswordAttribute($value)
    {
        // Preserve empty values (no change)
        if (empty($value)) {
            $this->attributes['password'] = $value;
            return;
        }

        // If the value already looks like a bcrypt hash, store it as-is
        if (is_string($value) && preg_match('/^\$2[aby]\$.{56}$/', $value)) {
            $this->attributes['password'] = $value;
            return;
        }

        // Otherwise, hash the plain-text password
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Role helpers
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAccounting()
    {
        return $this->role === 'accounting';
    }

    public function isHr()
    {
        return $this->role === 'hr';
    }
}
