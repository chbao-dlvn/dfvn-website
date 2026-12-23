<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layout extends Model
{
    use HasFactory;

    protected $table = 'layout';
    protected $fillable = [
        'name', 'path', 'type', 'created_by', 'updated_by'
    ];

}
