<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('workout_exercise', function (Blueprint $table) {
            $table->dropForeign(['exercise_id']);
            $table->foreign('exercise_id')
                ->references('id')
                ->on('exercises')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('workout_exercise', function (Blueprint $table) {
            $table->dropForeign(['exercise_id']);
            $table->foreign('exercise_id')
                ->references('id')
                ->on('exercises')
                ->cascadeOnDelete();
        });
    }
};
