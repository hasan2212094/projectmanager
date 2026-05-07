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
        Schema::create('presetasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workorder_id')->constrained('workorders');
            $table->string('workarea');
            $table->string('project');
            $table->foreignId('pt_id')->constrained('name_p_t_s');
            $table->string('user_pm');
            $table->decimal('qty');
            $table->date('target_date');
            $table->date('actualfinish_date')->nullable();
            $table->integer('status_pekerjaan')->default(0);
            $table->integer('persentase');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presetasis');
    }
};
