<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username',
        'password_hash',
        'raw_password_card',
        'full_name',
        'role',
        'class_id',
        'room_id',
        'active_session_id',
        'is_active',
    ];
    protected $useTimestamps = true;
}
