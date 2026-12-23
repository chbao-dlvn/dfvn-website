<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionsDetail extends Model
{
    use HasFactory;

    protected $table = 'options_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'options_id',
        'name'
    ];

    public function provinces()
    {
        return $this->belongsTo(Options::class);
    }
}
