<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundReportsDetail extends Model
{
    use HasFactory;
    protected $table = 'dfvn_fund_reports_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'dfvn_fund_reports_id',
        'name',
        'file',
    ];
}
