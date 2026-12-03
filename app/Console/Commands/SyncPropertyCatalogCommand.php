<?php

namespace App\Console\Commands;

use App\Services\SyncPropertyCatalog;
use Illuminate\Console\Command;

class SyncPropertyCatalogCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'properties:sync-catalog
        {--dry-run : Show what would change without writing}
        {--only-existing : Update existing rows only, never create new ones}
        {--replace-images : Use catalog photos even where an admin uploaded photos}';

    /**
     * @var string
     */
    protected $description = 'Replace property content with the Saudi market placeholder catalog';

    public function handle(SyncPropertyCatalog $sync): int
    {
        $rows = collect($sync->plan())->map(fn (array $item): array => [
            $item['property']?->id ?? ($this->option('only-existing') ? 'skip' : 'new'),
            $item['property']?->title ?? '-',
            $item['entry']['title'],
            number_format($item['entry']['price']).' SAR',
        ]);

        $this->table(['ID', 'Current title', 'New title', 'Price'], $rows->all());

        $untouched = $sync->untouched();

        if ($untouched->isNotEmpty()) {
            $this->warn('Rows not covered by the catalog, left as they are: '.$untouched->pluck('id')->implode(', '));
        }

        if ($this->option('dry-run')) {
            $this->info('Dry run, nothing written.');

            return self::SUCCESS;
        }

        $result = $sync->handle(createMissing: ! $this->option('only-existing'),
            replaceImages: (bool) $this->option('replace-images'),
        );

        $this->info("Updated {$result['updated']}, created {$result['created']}, left {$result['untouched']} untouched.");

        return self::SUCCESS;
    }
}
