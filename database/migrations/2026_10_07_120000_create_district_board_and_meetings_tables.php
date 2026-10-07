<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('district_board_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('position');
            $table->timestamps();
        });

        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->dateTime('held_at')->index();
            $table->string('location')->nullable();
            $table->longText('agenda')->nullable();
            $table->timestamps();
        });

        Schema::create('meeting_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->date('due_date')->nullable();
            $table->string('status')->default('pending')->index();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('decision_assignments', function (Blueprint $table) {
            $table->foreignId('decision_id')->constrained('meeting_decisions')->cascadeOnDelete();
            $table->foreignId('board_member_id')->constrained('district_board_members')->cascadeOnDelete();
            $table->primary(['decision_id', 'board_member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_assignments');
        Schema::dropIfExists('meeting_decisions');
        Schema::dropIfExists('meetings');
        Schema::dropIfExists('district_board_members');
    }
};
