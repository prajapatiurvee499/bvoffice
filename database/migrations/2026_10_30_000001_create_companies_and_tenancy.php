<?php

use App\Support\Modules;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Multi-company support.
 *  - companies table (name, optional logo, optional address / GSTIN)
 *  - company_id on users, audit_logs and every module table
 *  - existing data is moved into a default company so nothing disappears
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $t) {
                $t->id();
                $t->string('name');
                $t->string('logo')->nullable();
                $t->string('address')->nullable();
                $t->string('gstin', 60)->nullable();
                $t->timestamps();
            });
        }

        foreach (['users', 'audit_logs'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'company_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unsignedBigInteger('company_id')->nullable()->index();
                });
            }
        }

        $tables = array_keys(Modules::all());
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'company_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unsignedBigInteger('company_id')->nullable()->index();
                });
            }
        }

        // Default company that receives all pre-existing data and users (except the platform admin).
        $defaultId = DB::table('companies')->orderBy('id')->value('id');
        if (!$defaultId) {
            $defaultId = DB::table('companies')->insertGetId([
                'name' => 'OfficeManager Pvt. Ltd.', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->whereNull('company_id')->update(['company_id' => $defaultId]);
            }
        }
        DB::table('users')->whereNull('company_id')->where('role', '!=', 'Super Admin')->update(['company_id' => $defaultId]);
    }

    public function down(): void
    {
        foreach (array_merge(['users', 'audit_logs'], array_keys(Modules::all())) as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'company_id')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->dropIndex($table . '_company_id_index');
                    $t->dropColumn('company_id');
                });
            }
        }
        Schema::dropIfExists('companies');
    }
};
