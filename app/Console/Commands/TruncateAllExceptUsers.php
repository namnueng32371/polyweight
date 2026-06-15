<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TruncateAllExceptUsers extends Command
{
    protected $signature = 'db:truncate-except-users';
    protected $description = 'Truncate all tables except users';

    public function handle()
    {
        // ปิด foreign key checks ชั่วคราว (สำคัญมาก!)
        Schema::disableForeignKeyConstraints();

        // ดึงชื่อทุกตาราง
        $tables = DB::connection()->getDoctrineSchemaManager()->listTableNames();

        foreach ($tables as $table) {
            if ($table !== 'users') {
                DB::table($table)->truncate();
                $this->info("Truncated: $table");
            }
        }

        Schema::enableForeignKeyConstraints();

        $this->info('All tables truncated except users.');
    }
}
