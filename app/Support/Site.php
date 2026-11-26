<?php

namespace App\Support;

use App\Models\SiteContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/**
 * Public-website content. Everything is read from the `site_contents` table.
 * config/site.json is only (a) the seed for that table and (b) a safety net
 * for a section that is missing from the table.
 */
class Site
{
    private static ?array $cache = null;

    public static function defaults(): array
    {
        static $d = null;
        return $d ??= json_decode(file_get_contents(config_path('site.json')), true) ?: [];
    }

    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $out = self::defaults();
        try {
            foreach (SiteContent::all() as $row) {
                $v = json_decode($row->value, true);
                if ($v !== null || $row->value === 'null') {
                    $out[$row->key] = $v;
                }
            }
        } catch (\Throwable $e) {
            // table not migrated yet: fall back to defaults
        }
        return self::$cache = $out;
    }

    /** Dot notation: Site::get('hero.lead') */
    public static function get(string $key, $default = null)
    {
        return data_get(self::all(), $key, $default);
    }

    public static function forget(): void
    {
        self::$cache = null;
    }

    /** Route name, absolute path or http(s) URL -> safe href. */
    public static function link(?string $target): string
    {
        $target = trim((string) $target);
        if ($target !== '' && Route::has($target)) {
            return route($target);
        }
        return preg_match('#^(/|https?://)#i', $target) ? $target : '#';
    }

    /** "auto:modules" / "auto:roles" are counted from config; anything else is shown as typed. */
    public static function stat($value): int
    {
        return match ((string) $value) {
            'auto:modules' => count(config('bvinfy.resources')),
            'auto:roles'   => count(config('bvinfy.roles')),
            default        => (int) $value,
        };
    }

    /** Numbers for the hero mock-up card; live database counts when hero.live_counts is on. */
    public static function heroStats(): array
    {
        $stats = self::get('hero.mock_stats', []);
        if (!filter_var(self::get('hero.live_counts', false), FILTER_VALIDATE_BOOLEAN)) {
            return $stats;
        }
        try {
            $live = [
                DB::table('employees')->whereNull('deleted_at')->where('status', 'Active')->count(),
                DB::table('leads')->whereNull('deleted_at')->whereNotIn('status', ['Won', 'Lost'])->count(),
                DB::table('invoices')->whereNull('deleted_at')->whereIn('status', ['Issued', 'Partially Paid', 'Overdue'])->count(),
            ];
            foreach ($stats as $i => &$s) {
                if (isset($live[$i])) {
                    $s['value'] = $live[$i];
                }
            }
            unset($s);
        } catch (\Throwable $e) {
        }
        return $stats;
    }
}
