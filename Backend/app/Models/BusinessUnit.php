<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessUnit extends Model
{
    use HasFactory;

    protected $table = 'tbl_businessunit';

    protected $fillable = [
        'site',
        'default_is_active',
        'email',
    ];

    protected $casts = [
        'site' => 'string',
        'default_is_active' => 'string',
    ];

    public function userLogin()
    {
        return $this->belongsTo(UserLogin::class, 'email', 'email');
    }
}
