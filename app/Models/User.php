<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role_id'];

    // Relation: User belongs to Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Check if user has a specific permission
    public function hasPermission($slug): bool
    {
        return $this->role 
            && $this->role->permissions 
            && $this->role->permissions->contains('slug', $slug);
    }

    // Check if user is Super Admin
    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->slug === 'super-admin';
    }
}
