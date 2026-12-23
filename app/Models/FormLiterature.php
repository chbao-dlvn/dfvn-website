<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FormLiterature extends Model
{
    use HasFactory;
    protected $table = 'dfvn_formsliterature';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'id',
        'nid',
        'uuid',
        'vid',
        'uid',
        'created_by',
        'updated_by',
        'author_name',
        'type',
        'created_at',
        'updated_at',
        'sticky',
        'promote',
        'status',
        'path_pid',
        'path_source',
        'logs',
        'document_date',
        'category',
        'sub_category',
        'search_uri'
    ];

    public function getFormLiteratureByID($id)
    {
        $data = DB::table('dfvn_formsliterature')
            ->select([
                'dfvn_formsliterature.*',
                'dfvn_formsliterature_detail.*',
            ])
            ->join('dfvn_formsliterature_detail', 'dfvn_formsliterature.id', '=', 'dfvn_formsliterature_detail.formsliterature_id')
            ->where('dfvn_formsliterature.id', '=', $id)
            ->first();

        return $data;
    }

    public function getFormLiteratureList($lang = 1)
    {
        $query = DB::table('dfvn_formsliterature')
            ->select([
                'dfvn_formsliterature.*',
                'dfvn_formsliterature_detail.*',
                DB::raw("CASE 
                    WHEN dfvn_formsliterature.sub_category = 'Investor Guide' THEN 1
                    WHEN dfvn_formsliterature.sub_category = 'Form' THEN 2
                    ELSE 3
                END AS sub_category_order")
            ])
            ->join('dfvn_formsliterature_detail', 'dfvn_formsliterature.id', '=', 'dfvn_formsliterature_detail.formsliterature_id')
            ->where('dfvn_formsliterature_detail.language_id', '=', $lang)
            ->where('dfvn_formsliterature.status', 1);

        $query = $query->orderBy('sub_category_order')->orderByDesc('dfvn_formsliterature.document_date')->get();

        return $query;
    }

    public function detail()
    {
        return $this->hasMany(FormLiteratureDetail::class, 'formsliterature_id', 'id');
    }
}
