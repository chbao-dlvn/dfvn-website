<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'contact';

    protected $fillable = [
        'full_name', 'email', 'address', 'phone', 'company', 'content', 'created_at', 'updated_at', 'seen', 'dang_la', 'current_url', 'agree_noidung1', 'agree_noidung2'
    ];

}
