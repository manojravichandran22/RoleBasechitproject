<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $fillable = ['name', 'guard_name', 'permission_group_id', 'display_name', 'status'];

    public function permissionGroup()
    {
        return $this->belongsTo(PermissionGroup::class, 'permission_group_id');
    }

    public function roles()
    {
        return $this->belongsToMany(RoleMaster::class, 'role_has_permissions', 'permission_id', 'role_id');
    }
}
