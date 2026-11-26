<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A message sent through the public website contact form. */
class Inquiry extends Model
{
    public const STATUSES = ['New', 'Contacted', 'Closed'];

    protected $guarded = [];
}
