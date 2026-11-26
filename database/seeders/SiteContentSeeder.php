<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use App\Support\Site;
use Illuminate\Database\Seeder;

/** Copies config/site.json into the database. Existing (edited) sections are never overwritten. */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Site::defaults() as $key => $value) {
            SiteContent::firstOrCreate(['key' => $key], [
                'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
            ]);
        }
    }
}
