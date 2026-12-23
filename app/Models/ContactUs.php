<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'contact';

    protected $fillable = [
        'full_name', 'title','email', 'phone', 'content', 'created_at', 'updated_at', 'seen', 'current_url'
    ];

    public static function getCountContactUnRead() {

        $total = DB::table('contact')->where('seen', 0)->count();

        return $total;
    }

}
