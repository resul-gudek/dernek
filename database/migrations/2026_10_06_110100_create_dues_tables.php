<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month')->nullable();
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->timestamps();
        });

        Schema::create('dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dues_period_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['member_id', 'dues_period_id']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('method', 20);
            $table->string('status', 20)->default('pending')->index();
            $table->string('merchant_oid', 64)->nullable()->unique();
            $table->string('reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->json('payload')->nullable();
            $table->string('failure_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('due_payment', function (Blueprint $table) {
            $table->foreignId('due_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->primary(['due_id', 'payment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('due_payment');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('dues');
        Schema::dropIfExists('dues_periods');
    }
};
