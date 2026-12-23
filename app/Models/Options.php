<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Options extends Model
{
    use HasFactory;

    protected $table = 'options';
    protected $fillable = [
        'featured','type','status', 'created_by', 'updated_by'
    ];

    public function detail()
    {
        return $this->hasMany(OptionsDetail::class);
    }
}
