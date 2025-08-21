<?php

namespace App\Models\User;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'username',
        'fullname',
        'email',
        'password',
        'role',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke transaksi
     */
    public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction\Transaction::class, 'user_id', 'user_id');
    }

    /**
     * GraphQL create user resolver
     */
    public function handle($_, array $args): User
{
    $input = $args['input'];

    // Hash password
    if (isset($input['password'])) {
        $input['password'] = bcrypt($input['password']);
    }

    // Default is_active = true
    if (!isset($input['is_active'])) {
        $input['is_active'] = true;
    }

    $user = self::create($input);

    // Ambil ulang biar semua field (termasuk user_id) pasti terisi
    return self::find($user->user_id);
}


    /**
     * GraphQL update user resolver
     */
    public function updateUser($_, array $args): User
    {
        $user = self::findOrFail($args['user_id']);
        $input = $args['input'];

        if (!empty($input['password'])) {
            $input['password'] = bcrypt($input['password']);
        } else {
            unset($input['password']);
        }

        $user->update($input);
        return $user;
    }

    /**
     * GraphQL delete user resolver
     */
    public function deleteUser($_, array $args): User
    {
        $user = self::findOrFail($args['user_id']);
        $user->delete();
        return $user;
    }
}
