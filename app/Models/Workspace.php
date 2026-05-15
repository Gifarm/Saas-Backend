<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = [
        'owner_id',
        'name',
        'slug'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'workspace_users'
        )->withPivot('role');
    }
    public function invitations()
    {
        return $this->hasMany(WorkspaceInvitation::class);
    }
}
