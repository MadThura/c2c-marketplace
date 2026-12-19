<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed reference data and local demo marketplace records.
     *
     * Location, category, and user seeders are safe to re-run.
     * Listing, conversation, favorite, and moderation demo rows are intended
     * for a fresh database. Re-running skips listing creation when demo
     * listings already exist.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call([
                LocationSeeder::class,
                CategorySeeder::class,
                UserSeeder::class,
                ListingSeeder::class,
                FavoriteSeeder::class,
                ConversationSeeder::class,
                ModerationSeeder::class,
            ]);
        });
    }
}
