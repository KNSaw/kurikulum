<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleChangeLog extends Model
{
    protected $table = 'damai_role_change_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_type',
        'user_key',
        'previous_roles',
        'new_roles',
        'changed_by',
        'changed_at',
    ];
}
