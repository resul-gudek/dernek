<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_no')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->text('national_id')->nullable();
            $table->string('national_id_hash', 64)->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable()->index();
            $table->date('birth_date')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('occupation')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->text('address')->nullable();
            $table->date('joined_at')->nullable();
            $table->string('status', 20)->default('candidate')->index();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->boolean('sms_opt_in')->default(true);
            $table->boolean('email_opt_in')->default(true);
            $table->timestamp('kvkk_accepted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('member_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_password_reset_tokens');
        Schema::dropIfExists('members');
    }
};
