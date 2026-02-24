<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->decimal('available_balance', 36, 18)->default(0);
            $table->decimal('locked_balance', 36, 18)->default(0);
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('customer_id')->constrained();
            $table->enum('type', [
                'deposit',
                'withdrawal',
                'withdrawal_fee',
                'lock',
                'unlock'
            ]);
            $table->decimal('amount', 36, 18);
            $table->string('currency');
            $table->unique('blockchain_txid');
            $table->integer('confirmations')->default(0);
            $table->enum('status', [
                'pending',
                'confirmed',
                'failed'
            ]);
            $table->string('reference_id')->nullable(); // для идемпотентности
            $table->timestamps();

            $table->unique(['reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
        Schema::dropIfExists('transactions');
    }
};
