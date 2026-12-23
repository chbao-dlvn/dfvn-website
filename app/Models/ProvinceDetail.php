<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProvinceDetail extends Model
{
    use HasFactory;

    protected $table = 'province_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'province_id',
        'name'
    ];

    public function provinces()
    {
        return $this->belongsTo(Province::class);
    }
}
