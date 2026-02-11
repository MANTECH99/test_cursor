<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_id')->constrained('tontines')->cascadeOnDelete();
            $table->unsignedInteger('cycle_number');
            $table->foreignId('beneficiary_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('total_amount');
            $table->date('due_date');
            $table->string('status')->default('pending'); // pending|completed
            $table->timestamps();

            $table->unique(['tontine_id', 'cycle_number']);
            $table->index(['tontine_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycles');
    }
};

