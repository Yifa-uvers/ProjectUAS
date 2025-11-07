<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'tbl_menu';

    protected $fillable = [
        'nama_menu',
        'navigate_url',
        'parent_menu',
    ];

    public function privileges()
    {
        return $this->hasMany(Privilege::class, 'allowed_menu');
    }
}
