<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedInteger('drop_rate_numerator')->nullable()->after('drop_table');
            $table->float('drop_rate_denominator')->nullable()->after('drop_rate_numerator');
        });

        foreach (DB::table('tasks')->orderBy('id')->cursor() as $task) {
            DB::table('tasks')->where('id', $task->id)->update([
                'drop_rate_numerator' => 1,
                'drop_rate_denominator' => 1 / $task->drop_rate,
            ]);
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedInteger('drop_rate_numerator')->nullable(false)->change();
            $table->decimal('drop_rate_denominator', 16, 6)->nullable(false)->change();
            $table->dropColumn('drop_rate');
        });
    }

    public function down(): void {
        Schema::table('tasks', function (Blueprint $table) {
            $table->decimal('drop_rate', 9, 9)->nullable()->after('drop_table');
        });

        foreach (DB::table('tasks')->orderBy('id')->cursor() as $task) {
            $rate = $task->drop_rate_denominator > 0
                ? $task->drop_rate_numerator / $task->drop_rate_denominator
                : 0;

            DB::table('tasks')->where('id', $task->id)->update([
                'drop_rate' => number_format($rate, 9, '.', ''),
            ]);
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->decimal('drop_rate', 9, 9)->nullable(false)->change();
            $table->dropColumn(['drop_rate_numerator', 'drop_rate_denominator']);
        });
    }
};
