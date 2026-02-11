<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('amount_per_cycle');
            $table->string('frequency'); // daily|weekly|monthly
            $table->unsignedInteger('total_members');
            $table->unsignedInteger('current_cycle')->default(1);
            $table->string('status')->default('active'); // active|completed|paused
            $table->string('join_code')->unique();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['status', 'frequency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};

