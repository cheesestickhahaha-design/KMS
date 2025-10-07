<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Use JSON to store multiple assigned roles
            if (!Schema::hasColumn('users', 'roles')) {
                $table->json('roles')->nullable()->after('role');
            }
        });

        // Backfill roles column from existing role value
        if (Schema::hasColumn('users', 'role') && Schema::hasColumn('users', 'roles')) {
            $users = DB::table('users')->select('id', 'role', 'roles')->get();
            foreach ($users as $user) {
                if ($user->role && empty($user->roles)) {
                    DB::table('users')->where('id', $user->id)->update([
                        'roles' => json_encode([$user->role]),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'roles')) {
                $table->dropColumn('roles');
            }
        });
    }
};
