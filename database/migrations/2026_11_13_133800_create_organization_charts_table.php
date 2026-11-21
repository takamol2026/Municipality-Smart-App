<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_charts', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->text('description');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_organization_charts AS
SELECT
    c.id,
    CASE WHEN c.image IS NULL OR c.image = '' THEN NULL WHEN c.image LIKE 'http://%' OR c.image LIKE 'https://%' THEN c.image ELSE CONCAT('storage/', TRIM(LEADING '/' FROM c.image)) END AS image_url,
    c.description,
    c.status,
    c.sort_order,
    c.created_at
FROM organization_charts c
WHERE c.status = 'active'
  AND c.deleted_at IS NULL
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_organization_charts');
        Schema::dropIfExists('organization_charts');
    }
};
