<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type'); // contribution|payout
            $table->string('provider'); // orange_money|wave
            $table->string('dexchange_transaction_id');
            $table->unsignedBigInteger('amount');
            $table->string('phone');
            $table->string('status')->default('pending'); // pending|success|failed
            $table->json('raw_response')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['dexchange_transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

