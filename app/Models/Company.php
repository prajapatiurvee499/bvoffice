<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One row per company (tenant). Users and every module record belong to a company. */
class Company extends Model
{
    protected $guarded = [];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** Public URL of the optional logo, or null when none was uploaded. */
    public function logoUrl(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }

    /** First letter of the name, shown in the round badge when there is no logo. */
    public function initial(): string
    {
        $c = mb_strtoupper(mb_substr(trim((string) $this->name), 0, 1));
        return $c !== '' ? $c : 'C';
    }
}
