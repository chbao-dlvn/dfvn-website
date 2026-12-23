<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuyDetail extends Model
{
    use HasFactory;

    protected $table = 'quy_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'quys_id',
        'name',
        'description'
    ];

    public function quys()
    {
        return $this->belongsTo(Quys::class);
    }
}
