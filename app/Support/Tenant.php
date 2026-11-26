<?php

namespace App\Support;

use App\Models\Company;

/**
 * Which company's data the signed-in user is looking at.
 *
 *   - company user ............. always their own company
 *   - platform admin ........... the company picked in the "Company" drop-down,
 *                                or every company when "All companies" is picked
 *   - guests / console ......... not restricted (public website, seeders, migrations)
 *
 * A platform admin is a Super Admin who is not attached to any company.
 */
class Tenant
{
    /** null = no restriction, 0 = no data (user has no company), >0 = that company only. */
    public static function id(): ?int
    {
        $u = auth()->user();
        if (!$u) {
            return null;
        }
        if ($u->company_id) {
            return (int) $u->company_id;
        }
        if ($u->isPlatformAdmin()) {
            $picked = (int) session('company_id', 0);
            return $picked > 0 ? $picked : null;
        }
        return 0;
    }

    /** The company to display in the header (null when a platform admin views all companies). */
    public static function company(): ?Company
    {
        static $cache = [];
        $id = self::id();
        if (!$id) {
            return null;
        }
        return $cache[$id] ??= Company::find($id);
    }

    /** Restrict a query-builder / Eloquent query to the current company. */
    public static function scope($query)
    {
        $id = self::id();
        return $id === null ? $query : $query->where('company_id', $id);
    }
}
