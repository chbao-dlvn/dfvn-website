<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerDetail extends Model
{
    use HasFactory;

    protected $table = 'banner_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'banner_id',
        'name',
        'image',
        'image2',
        'image_mobile',
        'title',
        'description',
        'note',
        'text_cta'
    ];

    public function banners()
    {
        return $this->belongsTo(Banner::class);
    }
}
