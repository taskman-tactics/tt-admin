<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bank_screenshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('bank_screenshot_types')->restrictOnDelete();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->string('screenshot_url');
            $table->string('discord_message_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bank_screenshots');
    }
};
