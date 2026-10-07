<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->boolean('dues_tracking')->default(true)->after('status');
            $table->decimal('monthly_dues_amount', 10, 2)->nullable()->after('dues_tracking');
        });

        Schema::create('transaction_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 10)->index();
            $table->boolean('is_system')->default(false);
            $table->timestamps();

            $table->unique(['name', 'type']);
        });

        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->string('creditor');
            $table->string('description')->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('incurred_at')->nullable();
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debt_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('paid_at');
            $table->string('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index();
            $table->foreignId('transaction_category_id')->constrained()->restrictOnDelete();
            $table->date('date')->index();
            $table->decimal('amount', 12, 2);
            $table->string('description')->nullable();
            $table->string('handed_by')->nullable();
            $table->string('received_by')->nullable();
            $table->foreignId('payment_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->foreignId('debt_payment_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $now = now();
        foreach ([
            ['Aidat', 'income', true],
            ['Bağış', 'income', false],
            ['Genel Gider', 'expense', false],
            ['Kira', 'expense', false],
            ['Borç Ödemesi', 'expense', true],
        ] as [$name, $type, $system]) {
            DB::table('transaction_categories')->insert([
                'name' => $name, 'type' => $type, 'is_system' => $system,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('debt_payments');
        Schema::dropIfExists('debts');
        Schema::dropIfExists('transaction_categories');
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['dues_tracking', 'monthly_dues_amount']);
        });
    }
};
