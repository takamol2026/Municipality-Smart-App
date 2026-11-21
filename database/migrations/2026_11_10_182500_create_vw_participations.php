<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_participations AS
SELECT
    p.id,
    p.title,
    p.description,
    CASE WHEN p.image IS NULL OR p.image = '' THEN NULL WHEN p.image LIKE 'http://%' OR p.image LIKE 'https://%' THEN p.image ELSE CONCAT('storage/', TRIM(LEADING '/' FROM p.image)) END AS image_url,
    p.latitude,
    p.longitude,
    p.full_name,
    p.phone,
    p.district_id,
    d.name AS district_name,
    p.status,
    p.created_at
FROM participations p
LEFT JOIN districts d
    ON d.id = p.district_id
   AND d.deleted_at IS NULL
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_participations');
    }
};
