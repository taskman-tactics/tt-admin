<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->dropForeign(['modifier_id']);
            $table->dropForeign(['submission_id']);
        });

        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->dropUnique(['modifier_id', 'submission_id']);
        });

        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->foreign('modifier_id')
                ->references('id')
                ->on('modifiers')
                ->cascadeOnDelete();

            $table->foreign('submission_id')
                ->references('id')
                ->on('submissions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void {
        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->dropForeign(['modifier_id']);
            $table->dropForeign(['submission_id']);
        });

        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->unique(['modifier_id', 'submission_id']);
        });

        Schema::table('modifier_submission', function (Blueprint $table) {
            $table->foreign('modifier_id')
                ->references('id')
                ->on('modifiers')
                ->cascadeOnDelete();

            $table->foreign('submission_id')
                ->references('id')
                ->on('submissions')
                ->cascadeOnDelete();
        });
    }
};
