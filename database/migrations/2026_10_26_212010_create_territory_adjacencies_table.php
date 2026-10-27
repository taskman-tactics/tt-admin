<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('territory_adjacencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained('territories')->cascadeOnDelete();
            $table->foreignId('adjacent_territory_id')->constrained('territories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['territory_id', 'adjacent_territory_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('territory_adjacencies');
    }
};
