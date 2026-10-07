<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->string('status')->default('planned')->index()->after('location');
        });

        // Geçmiş tarihli toplantılar zaten yapılmış sayılır.
        DB::table('meetings')->where('held_at', '<', now())->update(['status' => 'held']);

        Schema::create('meeting_agenda_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('detail')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Eski tek parça gündem metni tek bir gündem maddesi olarak taşınır.
        DB::table('meetings')->whereNotNull('agenda')->orderBy('id')->each(function ($meeting) {
            $text = trim(strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>'], "\n", $meeting->agenda)));

            if ($text !== '') {
                DB::table('meeting_agenda_items')->insert([
                    'meeting_id' => $meeting->id, 'title' => 'Gündem', 'detail' => $text,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        });

        Schema::table('meetings', fn (Blueprint $table) => $table->dropColumn('agenda'));
    }

    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->longText('agenda')->nullable();
            $table->dropColumn('status');
        });
        Schema::dropIfExists('meeting_agenda_items');
    }
};
