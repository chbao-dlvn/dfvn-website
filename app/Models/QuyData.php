<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuyData extends Model
{
    use HasFactory;

    protected $table = 'quy_data';
    public $timestamps = true;

    protected $fillable = [
        'quys_id',
        'value',
        'type',
        'status',
        'published_at',
        'created_at',
        'updated_at',
        'logs',
    ];

    public function quys()
    {
        return $this->belongsTo(Quys::class);
    }

    public function getLastData($quyId){
        $quys = DB::table('quy_data')
            ->select([
                'quy_data.*'
            ])
            ->where('quy_data.quys_id', '=', (int)$quyId)
            ->where('quy_data.status', '=', EnumCommon::STATUS_ACTIVE)
            ->orderBy('quy_data.published_at', 'desc')
            ->first();

        return $quys;
    }

    public function getQuyData($quyId, $date){
        $quys = DB::table('quy_data')
            ->select([
                'quy_data.*'
            ])
            ->where('quy_data.quys_id', '=', (int)$quyId)
            ->where('quy_data.published_at', '=', $date)
            ->where('quy_data.status', '=', EnumCommon::STATUS_ACTIVE)
            ->get()->first();

        return $quys;
    }

    public function getQuyDataLabel($arrQuyId, $dateFrom, $dateTo){
        $quys = DB::table('quy_data')
            ->select([
                'quy_data.published_at'
            ])
            ->whereIn('quy_data.quys_id' ,$arrQuyId)
            ->where('quy_data.published_at', '<=', $dateTo)
            ->where('quy_data.published_at', '>=', $dateFrom)
            ->where('quy_data.status', '=', EnumCommon::STATUS_ACTIVE)
            ->orderBy('quy_data.published_at', 'asc')
            ->groupBy('quy_data.published_at')
            ->get();

        return $quys;
    }
}
