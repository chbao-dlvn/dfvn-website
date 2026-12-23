<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $table = 'province';
    protected $fillable = [
        'parent_id', 'status', 'sort','type', 'created_by', 'updated_by'
    ];

    public function setParentIdAttribute($value)
    {
        $this->attributes['parent_id'] = $value ??  EnumCommon::STATUS_INACTIVE;
    }

    public function detail()
    {
        return $this->hasMany(ProvinceDetail::class);
    }
}
