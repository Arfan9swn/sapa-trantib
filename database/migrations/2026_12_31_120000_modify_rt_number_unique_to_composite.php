<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::table('rts', function (Blueprint $table) {
            $table->dropUnique(['rt_number']);
            $table->unique(['kelurahan_id', 'rt_number'], 'rts_kelurahan_id_rt_number_unique');
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::table('rts', function (Blueprint $table) {
            $table->dropUnique('rts_kelurahan_id_rt_number_unique');
            $table->unique('rt_number');
        });
    }
};
