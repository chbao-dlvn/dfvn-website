<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Laravel\Scout\Searchable;

class PagesChildren extends Model
{
    use HasFactory;

    protected $table = 'page_child';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'pages_children_id'
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
