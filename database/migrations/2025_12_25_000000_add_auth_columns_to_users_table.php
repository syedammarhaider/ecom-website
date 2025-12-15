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
        Schema::table('users', function (Blueprint $table) {
            // Add missing authentication columns
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->unique()->after('user_id');
            }
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->after('email');
            }
            if (!Schema::hasColumn('users', 'password')) {
                $table->string('password')->after('name');
            }
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken()->after('email_verified_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email', 'name', 'password', 'email_verified_at', 'remember_token']);
        });
    }
};
