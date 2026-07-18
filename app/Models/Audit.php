<?php

namespace App\Models;

use OwenIt\Auditing\Models\Audit as BaseAudit;

class Audit extends BaseAudit
{
    protected $fillable = [
        'old_values',
        'new_values',
        'meta',
        'event',
        'auditable_id',
        'auditable_type',
        'user_id',
        'user_type',
        'url',
        'ip_address',
        'user_agent',
        'tags',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'meta'       => 'array',
    ];
}
