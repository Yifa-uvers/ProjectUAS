<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $table = 'tbl_region';

    protected $fillable = [
        'email',
        'allowed_site',
        'allowed_db',
    ];

    protected $casts = [
        'allowed_site' => 'string',
        'allowed_db' => 'integer',
    ];

    public function userLogin()
    {
        return $this->belongsTo(UserLogin::class, 'email', 'email');
    }
}
