<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DescribeTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:describe-table {table}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Describe the schema of a given table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $table = $this->argument('table');

        $this->info("Describing table: $table");

        $columns = DB::select("DESCRIBE $table");

        $headers = ['Field', 'Type', 'Null', 'Key', 'Default', 'Extra'];

        $rows = array_map(function ($col) {
            return [
                $col->Field,
                $col->Type,
                $col->Null,
                $col->Key,
                $col->Default,
                $col->Extra,
            ];
        }, $columns);

        $this->table($headers, $rows);
    }
}
