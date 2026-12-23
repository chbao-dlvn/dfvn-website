<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorRelationsNewsDetail extends Model
{
    use HasFactory;
    protected $table = 'dfvn_news_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'dfvn_news_id',
        'name',
        'summary',
        'description',
        'image',
    ];
}
