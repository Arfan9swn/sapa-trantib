<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('kelurahans', function (Blueprint $table) {
            $table->unsignedInteger('kelurahan_id')->primary()->autoIncrement();
            $table->string('nama', 100);
            $table->string('kode', 20)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Default Kelurahan used to backfill existing RTs / reports without data loss.
        $defaultId = \App\Models\Kelurahan::insertGetId([
            'nama'     => 'Kelurahan Center',
            'kode'     => 'KL-001',
            'is_active'=> true,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        Schema::table('rts', function (Blueprint $table) {
            $table->unsignedInteger('kelurahan_id')->nullable()->after('rt_id');
            $table->foreign('kelurahan_id')
                ->references('kelurahan_id')->on('kelurahans')
                ->onDelete('restrict');
        });
        \App\Models\RT::query()->update(['kelurahan_id' => $defaultId]);

        Schema::table('reports', function (Blueprint $table) {
            $table->unsignedInteger('kelurahan_id')->nullable()->after('report_id');
            $table->foreign('kelurahan_id')
                ->references('kelurahan_id')->on('kelurahans')
                ->onDelete('restrict');
        });
        \App\Models\Reps::query()->update(['kelurahan_id' => $defaultId]);

        Schema::table('new_residence_reports', function (Blueprint $table) {
            $table->unsignedInteger('kelurahan_id')->nullable()->after('new_residence_id');
            $table->foreign('kelurahan_id')
                ->references('kelurahan_id')->on('kelurahans')
                ->onDelete('restrict');
        });
        \App\Models\NewResidenceReport::query()->update(['kelurahan_id' => $defaultId]);
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::table('new_residence_reports', function (Blueprint $table) {
            $table->dropForeign(['kelurahan_id']);
            $table->dropColumn('kelurahan_id');
        });
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['kelurahan_id']);
            $table->dropColumn('kelurahan_id');
        });
        Schema::table('rts', function (Blueprint $table) {
            $table->dropForeign(['kelurahan_id']);
            $table->dropColumn('kelurahan_id');
        });
        Schema::dropIfExists('kelurahans');
    }
};
