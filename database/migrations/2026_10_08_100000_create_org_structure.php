<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Başkanlık → komisyon → birim ağacı.
        Schema::create('org_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('org_units')->restrictOnDelete();
            $table->string('level')->index();
            $table->string('name');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Kişi kartı: görev bilgisi artık atamalarda (tarihçe için).
        Schema::table('district_board_members', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->foreignId('user_id')->nullable()->after('email')->constrained()->nullOnDelete();
            $table->dropColumn('position');
        });

        // Kim, hangi komisyon/birimde, hangi tarihler arasında hangi görevi yaptı.
        Schema::create('org_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('district_board_members')->cascadeOnDelete();
            $table->foreignId('org_unit_id')->constrained('org_units')->cascadeOnDelete();
            $table->string('position')->default('member');
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['org_unit_id', 'ended_on']);
            $table->index(['person_id', 'ended_on']);
        });

        Schema::table('meetings', function (Blueprint $table) {
            $table->foreignId('org_unit_id')->nullable()->after('id')->constrained('org_units')->nullOnDelete();
            $table->timestamp('reminder_sent_at')->nullable()->after('status');
        });

        Schema::create('meeting_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('district_board_members')->cascadeOnDelete();
            $table->string('status')->default('invited');
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->unique(['meeting_id', 'person_id']);
        });

        Schema::create('unit_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('org_unit_id')->constrained('org_units')->cascadeOnDelete();
            $table->date('period_start')->index();
            $table->string('title')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('unit_report_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_report_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_report_items');
        Schema::dropIfExists('unit_reports');
        Schema::dropIfExists('meeting_attendees');
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('org_unit_id');
            $table->dropColumn('reminder_sent_at');
        });
        Schema::dropIfExists('org_assignments');
        Schema::table('district_board_members', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('email');
            $table->string('position')->default('member');
        });
        Schema::dropIfExists('org_units');
    }
};
