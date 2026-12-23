<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';
    protected $fillable = [
        'name', 'type', 'created_by', 'updated_by'
    ];

    public function detail()
    {
        return $this->hasMany(SettingDetail::class);
    }

    public static function getDetailSettingByName($name) {

        $page = DB::table('settings')
            ->select([
                'settings.*',
                'settings_detail.name as name_detail',
                'settings_detail.language_id as language_id',
            ])
            ->join('settings_detail', 'settings.id', '=', 'settings_detail.setting_id')
            ->where('settings.name', '=', $name);

        return $page->get()->toArray();
    }

    public static function getDetailSettingByNameLang($name, $language_id) {

        $page = DB::table('settings')
            ->select([
                'settings.*',
                'settings_detail.name as name_detail',
                'settings_detail.language_id as language_id',
            ])
            ->join('settings_detail', 'settings.id', '=', 'settings_detail.setting_id')
            ->where('settings.name', '=', $name)
            ->where('settings_detail.language_id', '=', $language_id);

        return $page->get()->toArray();
    }
}
