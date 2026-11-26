<?php

use App\Support\Modules;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Creates one table per resource defined in config/bvinfy.php. */
return new class extends Migration {
    public function up(): void
    {
        foreach (Modules::all() as $key => $r) {
            if (Schema::hasTable($key)) {
                continue;
            }
            Schema::create($key, function (Blueprint $t) use ($r) {
                $t->id();
                foreach ($r['fields'] as $name => $f) {
                    match ($f['type']) {
                        'money', 'number' => $t->decimal($name, 14, 2)->nullable(),
                        'date'            => $t->date($name)->nullable(),
                        'textarea'        => $t->text($name)->nullable(),
                        default           => $t->string($name)->nullable(),
                    };
                }
                $t->timestamps();
                $t->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(array_keys(Modules::all())) as $key) {
            Schema::dropIfExists($key);
        }
    }
};
