<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeadCalculate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'lead_calculate';

    protected $fillable = [
        'name', 'email', 'gender', 'phone', 'birthday', 'income', 'product', 'sub_product', 'type', 'seen', 'link_pdf', 'description', 'total_money', 'total_fee', 'created_at', 'updated_at', 'province', 'district', 'json', 'current_url', 'source', 'agree_form', 'agree_noidung2'
    ];

    public function getSource(){
        $lead = DB::table('lead_calculate')
            ->select([
                'lead_calculate.source'
            ])
            ->where('lead_calculate.source', '!=', null)
            ->where('lead_calculate.source', '!=', '')
            ->groupBy('lead_calculate.source')
            ->get()->toArray();

        return $lead;
    }

}
