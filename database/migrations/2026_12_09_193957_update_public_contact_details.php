<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Old public phone numbers and emails, and what replaces them.
     *
     * @var array<string, string>
     */
    private array $replacements = [
        '0503422777 / 0580037374' => '+966 55 216 1155',
        '+966 50 342 2777' => '+966 55 216 1155',
        '0503422777' => '+966 55 216 1155',
        '+966 11 234 5678' => '+966 55 216 1155',
        'broker@luxuria.sa' => 'broker@luxuria.com.sa',
        'info@luxuria.com.sa' => 'broker@luxuria.com.sa',
        'info@luxuria.sa' => 'broker@luxuria.com.sa',
        'sales@luxuria.sa' => 'broker@luxuria.com.sa',
        'privacy@luxuria.sa' => 'broker@luxuria.com.sa',
        'legal@luxuria.sa' => 'broker@luxuria.com.sa',
    ];

    /**
     * @var array<string, list<string>>
     */
    private array $columns = [
        'faqs' => ['question', 'question_ar', 'answer', 'answer_ar'],
        'translations' => ['value'],
        'custom_pages' => ['title', 'title_ar', 'content', 'content_ar', 'meta_description', 'meta_description_ar'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $columns = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn($table, $column)));

            DB::table($table)->orderBy('id')->each(function (object $row) use ($table, $columns): void {
                $changes = [];

                foreach ($columns as $column) {
                    if (! is_string($row->{$column})) {
                        continue;
                    }

                    $updated = strtr($row->{$column}, $this->replacements);

                    if ($updated !== $row->{$column}) {
                        $changes[$column] = $updated;
                    }
                }

                if ($changes !== []) {
                    DB::table($table)->where('id', $row->id)->update($changes);
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};
