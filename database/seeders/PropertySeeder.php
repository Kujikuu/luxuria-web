<?php

namespace Database\Seeders;

use App\Services\SyncPropertyCatalog;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SyncPropertyCatalog $sync): void
    {
        $sync->handle();
    }
}
