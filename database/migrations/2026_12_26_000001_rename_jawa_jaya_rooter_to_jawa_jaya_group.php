<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Normalize persisted entity name references to "PT Jawa Jaya Group"
     * across existing CMS/content tables safely and idempotently.
     */
    public function up(): void
    {
        $this->replaceAcrossTables([
            '/(?:\bPT\.?\s+)?JAWA JAYA (?:ROOTER|GROUP)\b/' => 'PT JAWA JAYA GROUP',
            '/(?:\bPT\.?\s+)?Jawa Jaya (?:Rooter|Group)\b/' => 'PT Jawa Jaya Group',
            '/(?:\bpt\.?\s+)?jawa jaya (?:rooter|group)\b/' => 'pt jawa jaya group',
        ]);
    }

    /**
     * Reverse the entity name replacement if rolled back.
     */
    public function down(): void
    {
        $this->replaceAcrossTables([
            '/\bPT JAWA JAYA GROUP\b/' => 'PT JAWA JAYA ROOTER',
            '/\bPT Jawa Jaya Group\b/' => 'PT Jawa Jaya Rooter',
            '/\bpt jawa jaya group\b/' => 'pt jawa jaya rooter',
        ]);
    }

    /**
     * @param  array<string, string>  $patterns
     */
    private function replaceAcrossTables(array $patterns): void
    {
        $targets = [
            'company_pages' => ['title', 'subtitle', 'content', 'meta_title', 'meta_description', 'sections_data'],
            'faqs' => ['question', 'answer'],
            'articles' => ['title', 'excerpt', 'content', 'tags', 'meta_title', 'meta_description'],
            'coverage_areas' => [
                'meta_title',
                'meta_description',
                'geo_keywords',
                'content',
                'presence_description',
                'local_problem_profile',
                'dispatch_route_note',
                'cta_headline',
                'cta_button_text',
                'cta_whatsapp_text',
                'faqs',
                'advantages',
                'service_categories',
                'comparison_data',
                'supporting_tags',
            ],
            'services' => ['title', 'short_description', 'description', 'meta_title', 'meta_description'],
            'galleries' => ['title', 'description', 'content'],
            'portfolios' => ['title', 'client_name', 'description'],
            'site_settings' => ['value'],
        ];

        $regexPatterns = array_keys($patterns);
        $replacements = array_values($patterns);

        foreach ($targets as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existingColumns = array_values(array_filter(
                $columns,
                static fn (string $col): bool => Schema::hasColumn($table, $col)
            ));

            if ($existingColumns === []) {
                continue;
            }

            $rows = DB::table($table)->select(array_merge(['id'], $existingColumns))->get();

            foreach ($rows as $row) {
                $updates = [];
                foreach ($existingColumns as $col) {
                    $value = $row->{$col};
                    if (! is_string($value) || $value === '') {
                        continue;
                    }

                    $replaced = preg_replace($regexPatterns, $replacements, $value);
                    if (is_string($replaced) && $replaced !== $value) {
                        $updates[$col] = $replaced;
                    }
                }

                if ($updates !== []) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }
};
