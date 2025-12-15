<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('users', 'user_id')) {
            // Rename 'user_id' to 'id' as primary key
            Schema::table('users', function (Blueprint $table) {
               $table->renameColumn('user_id', 'id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'id')) {
            // Rename 'id' back to 'user_id'
            Schema::table('users', function (Blueprint $table) {
               $table->renameColumn('id', 'user_id');
            });
        }
    }
};
