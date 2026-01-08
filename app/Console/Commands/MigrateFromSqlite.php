<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateFromSqlite extends Command
{
    protected $signature = 'migrate:from-sqlite';
    protected $description = 'Migrate data from SQLite to MySQL';

    public function handle()
    {
        try {
            // Create a connection to SQLite
            $sqlite = DB::connection('sqlite_old');
            $mysql = DB::connection('mysql');

            $tables = [
                'users',
                'destinations',
                'accommodations',
                'culinary_places',
                'tourism_packages',
                'cultural_events',
                'souvenirs',
                'photo_galleries',
            ];

            foreach ($tables as $table) {
                $this->info("Migrating $table...");
                
                try {
                    $data = $sqlite->table($table)->get();
                    
                    if ($data->count() > 0) {
                        // Insert in batches
                        $chunks = $data->chunk(100);
                        foreach ($chunks as $chunk) {
                            $mysql->table($table)->insertOrIgnore($chunk->toArray());
                        }
                        $this->line("✓ $table: " . $data->count() . " records migrated");
                    } else {
                        $this->line("⊘ $table: No data to migrate");
                    }
                } catch (\Exception $e) {
                    $this->error("✗ Error migrating $table: " . $e->getMessage());
                }
            }

            $this->info("\n✓ Migration complete!");
        } catch (\Exception $e) {
            $this->error('Migration failed: ' . $e->getMessage());
        }
    }
}
