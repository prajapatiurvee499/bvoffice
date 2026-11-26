<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Applies the new website name and contact email to content that is already stored in the database. */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('site_contents')) {
            return;
        }
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

        foreach (DB::table('site_contents')->get() as $row) {
            $value = str_replace('BVINFY', 'OfficeManager', $row->value);

            if ($row->key === 'brand') {
                $brand = json_decode($value, true);
                if (is_array($brand) && ($brand['logo'] ?? '') === 'B') {
                    $brand['logo'] = 'O';
                    $value = json_encode($brand, $flags);
                }
            }
            if ($row->key === 'contact_email') {
                $value = json_encode('bvinfy@gmail.com', $flags);
            }
            if ($value !== $row->value) {
                DB::table('site_contents')->where('id', $row->id)->update(['value' => $value, 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // Content edits are not reverted.
    }
};
