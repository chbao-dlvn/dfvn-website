<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Quys extends Model
{
    use HasFactory;

    private $lang = null;
    protected $table = 'quys';
    protected $fillable = [
        'status', 'category_id', 'published_at', 'logs'
    ];

    public function detail()
    {
        return $this->hasMany(QuyDetail::class);
    }

    public function dataQuy()
    {
        return $this->hasMany(QuyData::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getListQuyByCate($cateId){
        $quys = DB::table('quys')
            ->select([
                'quys.*',
                'quy_detail.name as name',
                'quy_detail.description as description'
            ])
            ->join('quy_detail', 'quys.id', '=', 'quy_detail.quys_id')
            ->where('quys.category_id', '=', (int)$cateId)
            ->where('quys.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('quy_detail.language_id', '=', getCurrentLangId())
            ->orderBy('quys.published_at', 'desc')
            ->get()->toArray();

        return $quys;
    }

}
