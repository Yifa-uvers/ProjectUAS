<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Privilege extends Model
{
    use HasFactory;

    protected $table = 'tbl_privilege';

    protected $fillable = [
        'email',
        'allowed_menu',
        'is_active',
        'view',
        'edit',
        'add',
        'delete',
    ];

    protected $casts = [
        'is_active' => 'string',
        'view' => 'string',
        'edit' => 'string',
        'add' => 'string',
        'delete' => 'string',
        'allowed_menu' => 'integer',
    ];

    public function userLogin()
    {
        return $this->belongsTo(UserLogin::class, 'email', 'email');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'allowed_menu');
    }
}
