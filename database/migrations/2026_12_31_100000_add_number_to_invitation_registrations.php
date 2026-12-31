<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Davetiye numarası artık id değil: MySQL başarısız eklemelerde de sayacı ilerlettiği için numara atlıyordu.
        Schema::table('invitation_registrations', function (Blueprint $table) {
            $table->unsignedInteger('number')->nullable()->unique()->after('id');
            $table->string('phone_hash', 64)->nullable()->index()->after('identity_hash'); // telefon başına sınır için
        });

        // Forma yazılmış kayıtlar ellerindeki numarayı korur; yazılamamış olanların numarası boşa çıkar.
        DB::table('invitation_registrations')->whereNotNull('recorded_at')->update(['number' => DB::raw('id')]);
    }

    public function down(): void
    {
        Schema::table('invitation_registrations', function (Blueprint $table) {
            $table->dropUnique(['number']);
            $table->dropColumn('number');
            $table->dropIndex(['phone_hash']);
            $table->dropColumn('phone_hash');
        });
    }
};
