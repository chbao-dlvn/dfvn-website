<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InformationDisclosure extends Model
{
    use HasFactory;
    protected $table = 'dfvn_infomation_disclosure';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'id',
        'uuid',
        'nid',
        'vid',
        'uid',
        'author_name',
        'type',
        'created_at',
        'updated_at',
        'sticky',
        'promote',
        'langcode',
        'status',
        'path_pid',
        'path_source',
        'path_alias',
        'path_langcode',
        'revision_log',
        'title',
        'disclosure_link_uri',
        'disclosure_link_title',
        'disclosure_date',
        'disclosure_categor_value',
        'disclosure_categor',
        'disclosure_year',
        'document_date',
        'disclosure_year_value',
        'image_uri',
        'social_media_email',
        'social_media_linkedin',
        'social_media_twitter',
        'social_media_facebook',
        'body_info_disclosure_value',
        'body_info_disclosure_summary',
        'body_info_disclosure_format',
        'category_infomation_disclo',
        'information_disclosure_sea_uri',
        'information_disclosure_sea_title',
    ];


    public function detail()
    {
        return $this->hasMany(InfomationDisclosureDetail::class, 'infomation_disclosure_id', 'id');
    }
}
