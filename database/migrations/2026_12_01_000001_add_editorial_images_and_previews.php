<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->string('image')->nullable();
            $table->string('image_alt', 180)->nullable();
            $table->boolean('image_approved')->default(false);
            $table->boolean('preview_only')->default(false);
        });

        Schema::table('gallery_albums', function (Blueprint $table): void {
            $table->boolean('preview_only')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->dropColumn(['image', 'image_alt', 'image_approved', 'preview_only']);
        });

        Schema::table('gallery_albums', function (Blueprint $table): void {
            $table->dropColumn('preview_only');
        });
    }
};
