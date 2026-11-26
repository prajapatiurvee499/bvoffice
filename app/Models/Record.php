<?php

namespace App\Models;

use App\Support\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One generic model used for every config-defined resource table. */
class Record extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    /** Every query is limited to the signed-in user's company; new rows get that company. */
    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $q) {
            $id = Tenant::id();
            if ($id !== null) {
                $q->where($q->getModel()->getTable() . '.company_id', $id);
            }
        });

        static::creating(function (Record $m) {
            if (empty($m->company_id) && ($id = Tenant::id())) {
                $m->company_id = $id;
            }
        });
    }

    public static function of(string $table): static
    {
        $m = new static();
        $m->setTable($table);
        return $m;
    }
}
