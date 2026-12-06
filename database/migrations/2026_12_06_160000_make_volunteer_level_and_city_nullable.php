<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Ana sayfadaki kısa ön başvuru formu yalnızca ad ve telefon toplar. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('volunteer_applications', function (Blueprint $table) {
            $table->string('level', 40)->nullable()->change();
            $table->string('city', 60)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('volunteer_applications', function (Blueprint $table) {
            $table->string('level', 40)->nullable(false)->default('')->change();
            $table->string('city', 60)->nullable(false)->default('')->change();
        });
    }
};
