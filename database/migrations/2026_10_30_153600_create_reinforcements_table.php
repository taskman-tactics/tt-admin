<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reinforcements', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('territory_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('size');
            $table->unsignedInteger('troops');
            $table->foreignId('dispatched_by')->constrained('players')->restrictOnDelete();
            $table->timestamp('arrives_at');
            $table->timestamps();

            $table->index(['status', 'arrives_at']);
            $table->index(['team_id', 'territory_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('reinforcements');
    }
};
