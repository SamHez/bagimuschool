<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('email')->nullable()->change();
            $table->string('username', 64)->nullable()->unique();
        });

        DB::table('users')->select('id')
            ->where(fn ($query) => $query->where('is_admin', true)->orWhereNotNull('staff_role'))
            ->eachById(function (object $user): void {
                DB::table('users')->where('id', $user->id)->update(['username' => 'staff-'.$user->id]);
            });
    }

    public function down(): void
    {
        // Keep the email column nullable so username-only accounts and their history survive rollback.
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
