<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes so the admin lists stay fast with millions of complaints,
 * suggestions, participation records and audit log rows (years of use):
 * filter by status + newest first, date ranges, phone search, and the
 * audit log filters (user, subject) with newest first.
 */
return new class extends Migration
{
    private const SUBMISSIONS = ['complaints', 'suggestions', 'participations'];

    public function up(): void
    {
        foreach (self::SUBMISSIONS as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->index(['status', 'id'], $table->getTable().'_status_id_index');
                $table->index('created_at', $table->getTable().'_created_at_index');
                $table->index('phone', $table->getTable().'_phone_index');
            });
        }

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['user_id', 'id'], 'audit_logs_user_id_id_index');
            $table->index(['auditable_type', 'id'], 'audit_logs_auditable_type_id_index');
            $table->index(['action', 'id'], 'audit_logs_action_id_index');
        });
    }

    public function down(): void
    {
        foreach (self::SUBMISSIONS as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropIndex($table->getTable().'_status_id_index');
                $table->dropIndex($table->getTable().'_created_at_index');
                $table->dropIndex($table->getTable().'_phone_index');
            });
        }

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_user_id_id_index');
            $table->dropIndex('audit_logs_auditable_type_id_index');
            $table->dropIndex('audit_logs_action_id_index');
        });
    }
};
