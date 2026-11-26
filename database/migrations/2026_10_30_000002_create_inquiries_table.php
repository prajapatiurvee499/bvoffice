<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Stores every message sent from the public website contact form. */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('email', 160);
            $t->string('phone', 40)->nullable();
            $t->string('company', 160)->nullable();
            $t->text('message');
            $t->string('status', 20)->default('New')->index();
            $t->string('ip', 64)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
