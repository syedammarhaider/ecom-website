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
            // Rename user_id back to id if it exists
            if (Schema::hasColumn('users', 'user_id')) {
                $table->renameColumn('user_id', 'id');
            }
            $table->string('name')->after('id')->nullable();
            $table->string('email')->unique()->after('name');
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->string('password')->after('email_verified_at')->nullable();
            $table->rememberToken()->after('password');
            // Keep is_login if needed or add if missing
            if (!Schema::hasColumn('users', 'is_login')) {
                $table->boolean('is_login')->default(false)->after('remember_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'id')) {
                $table->renameColumn('id', 'user_id');
            }
            $table->dropColumn(['name', 'email', 'email_verified_at', 'password', 'remember_token']);
            if (Schema::hasColumn('users', 'is_login')) {
                $table->dropColumn('is_login');
            }
        });
    }
};
