<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table): void {
            $table->boolean('requires_site_photo_approval')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table): void {
            $table->dropColumn('requires_site_photo_approval');
        });
    }
};
