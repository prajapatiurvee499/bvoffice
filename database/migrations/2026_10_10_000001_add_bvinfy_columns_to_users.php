<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('Employee')->after('email');
            $t->string('phone')->nullable()->after('role');
            $t->boolean('active')->default(true)->after('phone');
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->string('user_name')->nullable();
            $t->string('action', 40);
            $t->string('resource', 80)->index();
            $t->unsignedBigInteger('record_id')->nullable();
            $t->string('summary', 500)->nullable();
            $t->string('ip', 64)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'active']));
    }
};
