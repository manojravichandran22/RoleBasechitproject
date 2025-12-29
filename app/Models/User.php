<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // role_master.id
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationship with RoleMaster
    public function role()
    {
        return $this->belongsTo(RoleMaster::class, 'role', 'id');
    }

    // Check if user has permission
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'role_has_permissions',
            'role_id',
            'permission_id',
            'role',     // users.role
            'id'        // permissions.id
        );
    }

    public function hasPermission(string $permission): bool
    {
        return $this->permissions()
            ->where('permissions.name', $permission)
            ->where('permissions.status', 1)
            ->exists();
    }

    public function checkPermissions(): array
    {
        return json_decode($this->permissions ?? '[]', true);
    }
}
