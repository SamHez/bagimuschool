<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table): void {
            $table->longText('profile')->nullable();
            $table->softDeletes();
        });

        Schema::create('submission_notification_reads', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'submission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_notification_reads');

        Schema::table('submissions', function (Blueprint $table): void {
            $table->dropColumn('profile');
            $table->dropSoftDeletes();
        });
    }
};
