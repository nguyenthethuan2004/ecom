<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'method',
        'route_name',
        'path',
        'url',
        'ip_address',
        'user_agent',
        'response_status',
        'subject_type',
        'subject_id',
        'description',
        'request_data',
    ];

    protected $casts = [
        'request_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
