<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('presetasis', function (Blueprint $table) {
            $table->string('task_name')->nullable()->after('project');

            $table->string('pic')->nullable()->after('task_name');

            $table->longText('activity_detail')->nullable()->after('pic');

            $table->date('bl_start')->nullable()->after('activity_detail');

            $table->date('bl_finish')->nullable()->after('bl_start');

            $table->date('actual_start')->nullable()->after('bl_finish');
            $table->integer('duration')->nullable()->after('actual_start');
            $table->integer('unit')->default(0)->after('duration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presetasis', function (Blueprint $table) {
            $table->dropColumn([
                'task_name',
                'pic',
                'activity_detail',
                'bl_start',
                'bl_finish',
                'actual_start',
                'duration',
                'unit'
            ]);
        });
    }
};
