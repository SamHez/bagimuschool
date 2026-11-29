<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', fn (Blueprint $table) => $table->dateTime('event_at')->nullable());
        Schema::table('site_settings', fn (Blueprint $table) => $table->boolean('registration_open')->default(true));
    }

    public function down(): void
    {
        Schema::table('articles', fn (Blueprint $table) => $table->dropColumn('event_at'));
        Schema::table('site_settings', fn (Blueprint $table) => $table->dropColumn('registration_open'));
    }
};
