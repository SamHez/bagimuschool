<?php

use Database\Seeders\SchoolVacancySeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new SchoolVacancySeeder)->run();
    }

    public function down(): void
    {
        // Staff may have edited the listings or accepted applications since installation.
    }
};
