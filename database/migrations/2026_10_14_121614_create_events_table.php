<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['pending', 'complete', 'cancelled']);
            $table->enum('type', ['attack', 'capture', 'points']);
            $table->json('details');
            $table->morphs('actor');
            $table->morphs('target');
            $table->foreignId('task_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('approver_id')->nullable()->constrained('admins')->restrictOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
