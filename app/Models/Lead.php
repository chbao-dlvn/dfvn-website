<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'leads';
    protected $fillable = [
        'name', 'source', 'email', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at', 'logs'
    ];

    public function getLeadBySource($source) {

        $lead = DB::table('leads')
            ->select([
                'leads.*'
            ])
            ->where('leads.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('leads.source', '=', $source)
            ->first();

        return $lead;
    }

    public function getAllLead() {

        $lead = DB::table('leads')
            ->select([
                'leads.*'
            ])
            ->get()->toArray();

        return $lead;
    }

}
