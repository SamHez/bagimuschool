<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            foreach (['address', 'location', 'map_query', 'admission_recipient', 'recruitment_recipient', 'enquiry_recipient'] as $column) {
                $table->string($column, 254)->nullable();
            }
        });

        Schema::create('workflow_mails', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('submission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference', 40)->index();
            $table->string('kind', 20);
            $table->string('purpose', 20);
            $table->text('recipient')->nullable();
            $table->string('status', 20)->default('queued')->index();
            $table->string('transport', 24)->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->string('failure', 100)->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->unique(['submission_id', 'purpose']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_mails');
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn(['address', 'location', 'map_query', 'admission_recipient', 'recruitment_recipient', 'enquiry_recipient']);
        });
    }
};
