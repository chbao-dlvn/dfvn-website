<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentDetail extends Model
{
    use HasFactory;

    protected $table = 'agent_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'agent_id',
        'name',
        'image',
        'address',
        'iframe'
    ];

    public function agents()
    {
        return $this->belongsTo(Agent::class);
    }
}
