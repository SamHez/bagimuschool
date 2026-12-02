<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $articles = [
            'preview-playing-and-learning' => [
                'slug' => 'preview-playing-and-learning',
                'title' => 'Learning through play at Bagimu',
                'description' => 'See how play gives younger pupils room to explore, try ideas and work together.',
                'body' => "Children learn by exploring materials, asking questions and talking about what they notice. Play helps them express their ideas and practise listening, sharing and taking turns.\n\nAt home, try asking your child to show you a game they enjoyed. Let them explain the rules or think of a new way to play together.",
                'published_at' => '2026-11-26 07:00:00',
            ],
            'preview-planning-a-school-visit' => [
                'slug' => 'planning-your-first-visit-to-bagimu',
                'title' => 'Planning your first visit to Bagimu',
                'description' => 'What to ask the school office before you visit and what to look for when you arrive.',
                'body' => "A school visit gives you a chance to see the learning spaces and talk about where your child would start. Contact the school office before you come to arrange a time and ask which classes currently have places.\n\nBring any questions you have about the school day, settling in, uniforms or what families need to provide. If your child is moving from another school, ask how the teachers can help with the transition.\n\nWhen you are ready to take the next step, the Admissions page lists the classes open for online applications and explains how to apply.",
                'published_at' => '2026-11-19 07:00:00',
            ],
        ];

        foreach ($articles as $previewSlug => $article) {
            $slug = $article['slug'];
            $target = DB::table('articles')->where('slug', $slug)->first();
            if ($target && ! $target->preview_only) {
                continue;
            }

            $published = [
                ...$article,
                'state' => 'published',
                'preview_only' => false,
                'updated_at' => now(),
            ];

            $preview = DB::table('articles')->where('slug', $target ? $slug : $previewSlug)->where('preview_only', true);
            if ($preview->update([...$published, 'image_approved' => false]) === 0) {
                DB::table('articles')->insertOrIgnore([...$published, 'created_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // Keep the published articles and any staff edits when rolling back code.
    }
};
