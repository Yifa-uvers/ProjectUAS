<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    use HasFactory;

    protected $table = 'tbl_user_login';

    protected $fillable = [
        'username',
        'pc_name',
        'is_active',
        'level',
        'email',
    ];

    protected $casts = [
        'is_active' => 'string',
        'level' => 'string',
    ];

    public function regions()
    {
        return $this->hasMany(Region::class, 'email', 'email');
    }

    public function businessUnits()
    {
        return $this->hasMany(BusinessUnit::class, 'email', 'email');
    }

    public function privileges()
    {
        return $this->hasMany(Privilege::class, 'email', 'email');
    }
}
