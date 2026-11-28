<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_role', 20)->nullable();
        });

        Schema::create('intakes', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 20);
            $table->string('term', 80);
            $table->string('state', 16)->default('draft');
            $table->dateTime('opens_at');
            $table->dateTime('closes_at');
            $table->timestamps();
            $table->index(['state', 'closes_at']);
        });

        Schema::create('intake_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intake_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->boolean('available')->default(true);
            $table->timestamps();
            $table->unique(['intake_id', 'name']);
        });

        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->string('description', 255);
            $table->string('location', 150);
            $table->string('employment_type', 40);
            $table->text('duties');
            $table->text('requirements');
            $table->string('state', 16)->default('draft');
            $table->dateTime('opens_at');
            $table->dateTime('closes_at');
            $table->timestamps();
            $table->index(['state', 'closes_at']);
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->string('description', 255);
            $table->text('body');
            $table->string('state', 16)->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
            $table->index(['state', 'published_at']);
        });

        Schema::create('gallery_albums', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->string('description', 255);
            $table->json('images');
            $table->boolean('photos_approved')->default(false);
            $table->string('state', 16)->default('draft');
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('admissions_notice', 255)->nullable();
            $table->text('privacy_notice')->nullable();
            $table->boolean('forms_enabled')->default(false);
            $table->timestamps();
        });
        DB::table('site_settings')->insert(['id' => 1]);

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 16);
            $table->string('reference', 28)->unique();
            $table->uuid('request_key')->unique();
            $table->string('status', 25)->default('received');
            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->foreignId('intake_class_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('intake_label', 110)->nullable();
            $table->string('class_label', 100)->nullable();
            $table->string('pupil_name', 120)->nullable();
            $table->foreignId('vacancy_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('vacancy_title', 150)->nullable();
            $table->string('cv_path')->nullable();
            $table->string('enquiry_type', 16)->nullable();
            $table->text('message')->nullable();
            $table->text('privacy_notice');
            $table->dateTime('notified_at')->nullable();
            $table->timestamps();
            $table->index(['kind', 'status', 'created_at']);
        });

        Schema::create('submission_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status', 25)->nullable();
            $table->string('to_status', 25)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['submission_events', 'submissions', 'site_settings', 'gallery_albums', 'articles', 'vacancies', 'intake_classes', 'intakes'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('staff_role'));
    }
};
