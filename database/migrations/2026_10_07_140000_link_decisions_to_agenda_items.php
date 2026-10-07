<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meeting_decisions', function (Blueprint $table) {
            $table->foreignId('agenda_item_id')->nullable()->after('meeting_id')
                ->constrained('meeting_agenda_items')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('meeting_decisions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agenda_item_id');
        });
    }
};
