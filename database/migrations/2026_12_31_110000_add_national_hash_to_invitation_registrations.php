<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // T.C. kimlik numarasının kendisi değil özeti tutulur; aynı numarayla ikinci davetiyeyi engeller.
        Schema::table('invitation_registrations', function (Blueprint $table) {
            $table->string('national_hash', 64)->nullable()->unique()->after('identity_hash');
        });
    }

    public function down(): void
    {
        Schema::table('invitation_registrations', function (Blueprint $table) {
            $table->dropUnique(['national_hash']);
            $table->dropColumn('national_hash');
        });
    }
};
