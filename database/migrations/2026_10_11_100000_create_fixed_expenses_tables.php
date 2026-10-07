<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('transaction_category_id')->constrained()->restrictOnDelete();
            $table->string('payee')->nullable();
            $table->decimal('expected_amount', 12, 2)->nullable();
            $table->unsignedTinyInteger('due_day');
            $table->unsignedTinyInteger('remind_days_before')->default(3);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('fixed_expense_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fixed_expense_id')->constrained()->cascadeOnDelete();
            $table->date('period');
            $table->date('due_date')->index();
            $table->decimal('amount', 12, 2)->nullable();
            $table->date('paid_at')->nullable()->index();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['fixed_expense_id', 'period']);
        });

        $now = now();
        foreach (['Elektrik', 'Su', 'Doğalgaz', 'İnternet / Telefon'] as $name) {
            DB::table('transaction_categories')->insertOrIgnore([
                'name' => $name, 'type' => 'expense', 'is_system' => false,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_expense_entries');
        Schema::dropIfExists('fixed_expenses');
    }
};
