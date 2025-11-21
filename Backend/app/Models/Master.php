<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    use HasFactory;

    protected $table = 'tbl_master';

    protected $fillable = [
        'email',
        'title',
        'description',
    ];

    protected $casts = [
        'email' => 'string',
        'title' => 'string',
        'description' => 'string',
    ];

    // Relasi ke UserLogin
    public function userLogin()
    {
        return $this->belongsTo(UserLogin::class, 'email', 'email');
    }

    // Relasi ke Detail (one-to-many)
    public function details()
    {
        return $this->hasMany(Detail::class, 'master_id');
    }
}
