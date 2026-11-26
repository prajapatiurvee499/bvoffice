<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Modules
{
    /** Parse config('bvinfy.resources') into structured arrays (cached per request). */
    public static function all(): array
    {
        static $out = null;
        if ($out !== null) {
            return $out;
        }
        $out = [];
        foreach (config('bvinfy.resources') as $key => $r) {
            $r['key'] = $key;
            $fields = [];
            foreach ($r['fields'] as $name => $spec) {
                $p = explode('|', $spec);
                $type = $p[1] ?? 'text';
                $fields[$name] = [
                    'name'  => $name,
                    'label' => $p[0],
                    'type'  => explode(':', $type)[0],
                    'ref'   => str_contains($type, ':') ? explode(':', $type, 2)[1] : null,
                    'flags' => $p[2] ?? '',
                    'opts'  => (isset($p[3]) && $p[3] !== '') ? explode(',', $p[3]) : [],
                ];
            }
            $r['fields'] = $fields;
            $out[$key] = $r;
        }
        return $out;
    }

    public static function get(string $key): array
    {
        $all = self::all();
        abort_unless(isset($all[$key]), 404);
        return $all[$key];
    }

    /** Can the signed-in user open this resource? */
    public static function allowed(array $r): bool
    {
        $u = auth()->user();
        if (!$u) {
            return false;
        }
        if (!empty($r['sensitive']) && !$u->sensitive()) {
            return false;
        }
        return $r['group'] === 'home' || !empty($r['open']) || $u->canGroup($r['group']);
    }

    /** Fields visible to the current user (hides salary/bank etc. from other roles). */
    public static function visible(array $r): array
    {
        $u = auth()->user();
        return array_filter($r['fields'], fn ($f) => !str_contains($f['flags'], 'x') || ($u && $u->sensitive()));
    }

    public static function listCols(array $r): array
    {
        return array_filter(self::visible($r), fn ($f) => str_contains($f['flags'], 'l'));
    }

    public static function options(array $f): array
    {
        if ($f['type'] === 'select') {
            return $f['opts'];
        }
        if ($f['type'] === 'ref' && $f['ref']) {
            [$t, $c] = explode('.', $f['ref']);
            return Tenant::scope(DB::table($t)->whereNull('deleted_at'))->orderBy($c)->pluck($c)->filter()->unique()->values()->all();
        }
        return [];
    }

    public static function money($v): string
    {
        return config('bvinfy.currency') . number_format((float) $v, 2);
    }

    public static function badge(?string $v): string
    {
        $good = ['Active', 'Approved', 'Paid', 'Won', 'Present', 'Resolved', 'Closed', 'Completed', 'Delivered', 'Received', 'Done', 'Accepted', 'Hired', 'Confirmed', 'In use'];
        $bad  = ['Rejected', 'Lost', 'Overdue', 'Absent', 'Cancelled', 'Resigned', 'Urgent', 'High', 'Retired', 'Expired', 'Inactive'];
        $warn = ['Pending', 'Draft', 'Open', 'Waiting', 'Partially Paid', 'On leave', 'Half-day', 'Probation', 'Medium', 'Late', 'Returned', 'Maintenance', 'On hold', 'Planned'];
        return in_array($v, $good, true) ? 'good' : (in_array($v, $bad, true) ? 'bad' : (in_array($v, $warn, true) ? 'warn' : 'info'));
    }

    /** Safe HTML for a table cell / detail value. */
    public static function cell(array $f, $v): string
    {
        if ($v === null || $v === '') {
            return '<span class="muted">—</span>';
        }
        return match ($f['type']) {
            'money'  => e(self::money($v)),
            'number' => e(rtrim(rtrim(number_format((float) $v, 2), '0'), '.')),
            'date'   => e(Carbon::parse($v)->format('d M Y')),
            'select' => '<span class="badge ' . self::badge($v) . '">' . e($v) . '</span>',
            default  => e($v),
        };
    }
}
