<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('articles')->insertOrIgnore([
            'slug' => 'bagimu-pre-and-primary-school-bbira-nakabugo-voted-among-the-best-schools-in-wakiso-district',
            'title' => 'Bagimu featured in a Wakiso school survey',
            'description' => 'From the school archives, a 2021 news item about a survey of schools in Wakiso district.',
            'body' => "In March 2021, Bagimu shared news of its inclusion in a survey of schools in Wakiso district. The original school post described how the survey considered childcare, school fees, accessibility and learning conditions.\n\nThe report highlighted the practical questions families ask when choosing a school, including how children are cared for, what opportunities they have to learn through play and how teachers work with parents.\n\nThis is an archived school update from March 2021. Contact the school office for current admissions information.",
            'state' => 'published',
            'published_at' => '2021-03-17 11:46:05',
            'created_at' => '2021-03-17 11:46:05',
            'updated_at' => '2021-03-17 11:46:05',
        ]);
    }

    public function down(): void
    {
        // Keep the published article and any staff edits when rolling back code.
    }
};
