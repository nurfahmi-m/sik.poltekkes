<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id_user';

    protected $allowedFields = [
        'id_peg',
        'username',
        'password',
        'device_id',
        'api_token',
        'id_role',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;

    // Ambil user + nama role
    public function getUsersWithRole()
    {
        return $this->select('users.*, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role', 'left')
            ->findAll();
    }

    // Ambil user berdasarkan id
    public function getUserById($id_user)
    {
        return $this->select('users.*, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role', 'left')
            ->where('users.id_user', $id_user)
            ->first();
    }

    public function getUserByUsername($username)
    {
        return $this->select('users.*, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role', 'left')
            ->where('users.username', $username)
            ->first();
    }

    // 🔒 Tambahan helper: ambil user berdasarkan token (buat autentikasi API)
    public function getUserByToken($token)
    {
        return $this->where('api_token', $token)
            ->where('status', 'Aktif')
            ->first();
    }
}
