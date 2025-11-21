<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    use HasFactory;

    protected $table = 'tbl_detail';

    protected $fillable = [
        'master_id',
        'item_name',
        'site',
        'value',
    ];

    protected $casts = [
        'master_id' => 'integer',
        'item_name' => 'string',
        'site' => 'string',
        'value' => 'string',
    ];

    // Relasi ke Master (belongs-to)
    public function master()
    {
        return $this->belongsTo(Master::class, 'master_id');
    }
}
