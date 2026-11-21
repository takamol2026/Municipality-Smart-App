<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        DB::statement("ALTER TABLE projects MODIFY COLUMN status_publish ENUM('in_progress', 'completed', 'not_started', 'cancelled') NOT NULL DEFAULT 'not_started'");
    }

    public function down(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        DB::table('projects')->where('status_publish', 'cancelled')->update(['status_publish' => 'not_started']);
        DB::statement("ALTER TABLE projects MODIFY COLUMN status_publish ENUM('in_progress', 'completed', 'not_started') NOT NULL DEFAULT 'not_started'");
    }
};
