<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES = ['customer' => 'Customer', 'admin' => 'Admin', 'super_admin' => 'Super admin'];

    // role and is_active are deliberately not fillable; they are set explicitly by trusted code.
    protected $fillable = ['name', 'email', 'password', 'phone', 'company'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class);
    }
}
