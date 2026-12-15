<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Davetiye numarası sayacı: id davetiye numarasıdır. Ad ve telefon burada tutulmaz (Google Form'a yazılır);
        // aynı ad + telefonun yeniden kaydını yakalamak için yalnızca ikisinin özeti saklanır.
        Schema::create('invitation_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('identity_hash', 64)->unique();
            $table->timestamp('recorded_at')->nullable(); // Google Form'a yazıldığı an
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_registrations');
    }
};
