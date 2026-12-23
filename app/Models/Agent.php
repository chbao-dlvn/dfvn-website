<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Agent extends Model
{
    use HasFactory;

    protected $table = 'agents';
    protected $fillable = [
        'province_id', 'status', 'phone', 'fax', 'lat', 'sort', 'lng', 'created_by', 'updated_by'
    ];

    public function detail()
    {
        return $this->hasMany(AgentDetail::class);
    }

    public function getAgentsByArrProvince($arrId, $lang) {
        $agents = DB::table('agents')
            ->select([
                'agents.*',
                'agent_detail.name as name',
                'agent_detail.image as image',
                'agent_detail.address as address',

            ])
            ->join('agent_detail', 'agents.id', '=', 'agent_detail.agent_id')
            ->join('province', 'province.id', '=', 'agents.province_id')
            ->join('province_detail', 'province.id', '=', 'province_detail.province_id')
            ->whereIn('agents.province_id',  $arrId)
            ->where('agents.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('agent_detail.language_id', '=', $lang)
            ->where('province_detail.language_id', '=', $lang)
            ->orderBy('agents.sort', 'ASC')
            ->get()->toArray();

        return $agents;
    }
}
