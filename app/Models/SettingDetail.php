<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingDetail extends Model
{
    use HasFactory;
    protected $table = 'settings_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'setting_id',
        'name',
    ];

    public function settings()
    {
        return $this->belongsTo(Setting::class);
    }
}
