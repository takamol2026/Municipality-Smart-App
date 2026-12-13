<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE projects MODIFY contract_price DECIMAL(18, 2) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE projects MODIFY contract_price BIGINT UNSIGNED NULL');
    }
};
