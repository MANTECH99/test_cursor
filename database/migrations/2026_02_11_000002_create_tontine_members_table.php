<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tontine_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_id')->constrained('tontines')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('position_order'); // ordre de réception
            $table->boolean('has_received')->default(false);
            $table->timestamps();

            $table->unique(['tontine_id', 'user_id']);
            $table->unique(['tontine_id', 'position_order']);
            $table->index(['tontine_id', 'has_received']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tontine_members');
    }
};

