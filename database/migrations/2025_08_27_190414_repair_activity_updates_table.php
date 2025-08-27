<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if activity_updates table exists but is missing columns
        if (Schema::hasTable('activity_updates')) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('activity_updates', 'user_id')) {
                Schema::table('activity_updates', function (Blueprint $table) {
                    $table->foreignId('user_id')->constrained()->onDelete('cascade');
                });
            }
            
            if (!Schema::hasColumn('activity_updates', 'status')) {
                Schema::table('activity_updates', function (Blueprint $table) {
                    $table->enum('status', ['done', 'pending'])->default('pending');
                });
            }
            
            if (!Schema::hasColumn('activity_updates', 'sms_count')) {
                Schema::table('activity_updates', function (Blueprint $table) {
                    $table->integer('sms_count')->nullable();
                });
            }
            
            if (!Schema::hasColumn('activity_updates', 'log_sms_count')) {
                Schema::table('activity_updates', function (Blueprint $table) {
                    $table->integer('log_sms_count')->nullable();
                });
            }
        }
    }

    public function down()
    {
        // This is a repair migration, so we don't want to drop columns in down()
    }
};