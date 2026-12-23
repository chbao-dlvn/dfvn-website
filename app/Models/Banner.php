<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    private $lang = null;
    protected $table = 'banners';
    protected $fillable = [
        'status', 'position', 'sort', 'link_to', 'date_from', 'date_to', 'created_by', 'updated_by', 'is_h1'
    ];

    public function detail()
    {
        return $this->hasMany(BannerDetail::class);
    }

    public function getBannerByPosition($position, $lang) {
        $this->lang = $lang;
        $now = date('Y-m-d H:i:s');

        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', $position)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', $this->lang);
            })->get()->toArray();

        return $banner;
    }
}
