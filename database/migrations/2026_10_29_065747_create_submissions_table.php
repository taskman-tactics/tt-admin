<?php

use App\Enums\SubmissionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->enum('status', SubmissionStatus::cases())->default(SubmissionStatus::Pending);
            $table->foreignId('task_id')->constrained()->restrictOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('players')->nullOnDelete();
            $table->string('discord_thread_id')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('submissions');
    }
};
