<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->unsignedInteger('issue_id')->primary()->autoIncrement();
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->foreign('user_id')->references('user_id')->on('users')->nullOnDelete();
            $table->string('title', 200);
            $table->text('description');
            $table->string('category', 100); // e.g. pothole, streetlight, garbage, water leak
            $table->string('status', 30)->default('open'); // open, in_progress, resolved, rejected
            $table->string('location', 255)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
