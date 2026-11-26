<?php

use App\Support\Modules;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the employee / payroll columns needed to fill the salary slip.
 * Reads the field list from config/bvinfy.php and only adds columns that are missing.
 */
return new class extends Migration {
    public function up(): void
    {
        foreach (['employees', 'payroll'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (Modules::all()[$table]['fields'] as $name => $f) {
                if (Schema::hasColumn($table, $name)) {
                    continue;
                }
                Schema::table($table, function (Blueprint $t) use ($name, $f) {
                    match ($f['type']) {
                        'money', 'number' => $t->decimal($name, 14, 2)->nullable(),
                        'date'            => $t->date($name)->nullable(),
                        'textarea'        => $t->text($name)->nullable(),
                        default           => $t->string($name)->nullable(),
                    };
                });
            }
        }
    }

    public function down(): void
    {
        // Columns are kept on rollback so salary data is never lost.
    }
};
