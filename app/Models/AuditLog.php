<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $guarded = [];

    public static function log(string $action, string $resource, $recordId = null, string $summary = ''): void
    {
        $u = auth()->user();
        static::create([
            'user_id'   => $u?->id,
            'user_name' => $u?->name ?? 'system',
            'company_id' => \App\Support\Tenant::id() ?: null,
            'action'    => $action,
            'resource'  => $resource,
            'record_id' => $recordId,
            'summary'   => mb_substr($summary, 0, 500),
            'ip'        => request()->ip(),
        ]);
    }
}
