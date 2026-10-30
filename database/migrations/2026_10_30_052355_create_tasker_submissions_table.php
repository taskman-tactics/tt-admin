<?php

use App\Enums\SubmissionStatus;
use App\Enums\TaskTier;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tasker_submissions', function (Blueprint $table) {
            $table->id();
            $table->enum('status', SubmissionStatus::cases())->default(SubmissionStatus::Pending);
            $table->enum('tier', TaskTier::cases());
            $table->string('task_name');
            $table->boolean('is_passive')->default(false);
            $table->string('screenshot_url')->nullable();
            $table->text('notes')->nullable();
            $table->string('discord_thread_id')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('players')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tasker_submissions');
    }
};
