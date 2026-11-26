<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One row per editable section of the public website (value is JSON). */
class SiteContent extends Model
{
    protected $guarded = [];
}
