<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('captures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('territory_id')->constrained()->restrictOnDelete();
            $table->foreignId('submission_id')->unique()->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('points_awarded');
            $table->timestamps();

            $table->index(['team_id', 'territory_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('captures');
    }
};
