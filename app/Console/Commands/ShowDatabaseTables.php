<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ShowDatabaseTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:show-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show all tables in the current database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $database = DB::getDatabaseName();
        $this->info("Listing tables for database: $database");

        $tables = DB::select('SHOW TABLES');
        $key = 'Tables_in_' . $database;

        foreach ($tables as $table) {
            $this->line($table->$key);
        }
    }
}
