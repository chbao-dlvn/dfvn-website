<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlideDetail extends Model
{
    use HasFactory;

    protected $table = 'slide_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'slide_id',
        'name',
        'image',
        'title',
        'description',
        'linkto'
    ];

    public function slide()
    {
        return $this->belongsTo(Slide::class);
    }
}
