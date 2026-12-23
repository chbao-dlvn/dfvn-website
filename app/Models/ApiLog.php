<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'response_id',
        'user_id',
        'method',
        'url',
        'route_name',
        'ip',
        'status_code',
        'duration_ms',
        'request_body',
        'response_body',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'status_code' => 'integer',
            'duration_ms' => 'float',
            'request_body' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
