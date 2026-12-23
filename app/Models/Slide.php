<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Slide extends Model
{
    use HasFactory;

    private $lang = null;
    protected $table = 'slide';
    protected $fillable = [
        'status', 'sort', 'type', 'year'
    ];

    public function detail()
    {
        return $this->hasMany(SlideDetail::class);
    }

    public function getSlideByType($lang, $type, $sort = 'asc'){
        $slide = DB::table('slide')
            ->select([
                'slide.*',
                'slide_detail.name as name',
                'slide_detail.title as title',
                'slide_detail.description as description',
                'slide_detail.image as image',
                'slide_detail.linkto as linkto'
            ])
            ->join('slide_detail', 'slide.id', '=', 'slide_detail.slide_id')
            ->where('slide_detail.language_id', '=', $lang)
            ->where('slide.type', '=', $type)
            ->where('slide.status', '=', EnumCommon::STATUS_ACTIVE)
            ->orderBy('slide.sort', $sort)
            ->get()->toArray();

        return $slide;
    }
}
