<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop unique index on email if present, then add composite unique on (email, role)
        Schema::table('users', function (Blueprint $table) {
            // Safe drop by index name; if your original migration named it differently, adjust here
            try {
                $table->dropUnique('users_email_unique');
            } catch (\Throwable $e) {
                // index might not exist; ignore
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique(['email', 'role'], 'users_email_role_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_role_unique');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('email', 'users_email_unique');
        });
    }
};
