<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('debts', function (Blueprint $table) {
            $table->string('unit', 5)->default('try')->after('amount');
            $table->decimal('amount', 12, 3)->change();
        });

        Schema::table('debt_payments', function (Blueprint $table) {
            $table->decimal('try_amount', 12, 2)->nullable()->after('amount');
            $table->decimal('amount', 12, 3)->change();
        });
    }

    public function down(): void
    {
        Schema::table('debt_payments', fn (Blueprint $table) => $table->dropColumn('try_amount'));
        Schema::table('debts', fn (Blueprint $table) => $table->dropColumn('unit'));
    }
};
