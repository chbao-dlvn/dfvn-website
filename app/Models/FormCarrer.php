<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormCarrer extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'form_career';

    protected $fillable = [
         'id_career','name', 'email', 'job', 'phone', 'description', 'file', 'seen', 'created_at', 'current_url'
    ];

    public function getCreatedAtAttribute($date)
    {
        return \Carbon\Carbon::parse($date)->format('d/m/Y H:i:s');
    }

    protected $casts = [
        'created_at' => "datetime:Y-m-d H:i:s",
    ];
}
