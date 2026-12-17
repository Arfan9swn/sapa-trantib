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
        Schema::create('system_logs', function (Blueprint $table) {
            $table->unsignedInteger('log_id')->primary()->autoIncrement();
            $table->unsignedInteger('actor_user_id')->nullable()->index();
            $table->foreign('actor_user_id')->references('user_id')->on('users')->nullOnDelete();
            $table->string('action'); // report_created, comment_created, account_created, otp_sent, login, logout
            $table->string('entity_type')->nullable(); // reports, report_comments, new_residence_reports, users, otp_verifications, session
            $table->unsignedInteger('entity_id')->nullable()->index();
            $table->longText('details')->nullable(); // JSON-encoded detail
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
