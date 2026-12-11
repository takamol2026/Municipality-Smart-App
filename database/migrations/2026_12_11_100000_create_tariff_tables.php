<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tariffs of the mobile app's calculators, editable in the admin panel
 * (sidebar «نرخ‌نامه‌ها»): safaei settings and zones, trade-licence groups
 * and trades. Filled once with the values of the municipality's documents
 * (database/data/herat_tariffs.php), so the app shows the same prices as
 * before until someone changes them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tariff_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->decimal('value', 18, 6);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('safaei_zones', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('district_number');
            $table->text('location');
            $table->unsignedTinyInteger('commercial_grade');
            $table->unsignedTinyInteger('residential_grade');
            $table->integer('sort_order')->default(0);
            $table->string('status', 20)->default('active');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['district_number', 'sort_order']);
        });

        Schema::create('jawaz_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number')->unique();
            $table->string('name', 255);
            $table->string('name_en', 255)->nullable();
            $table->string('status', 20)->default('active');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('jawaz_trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawaz_group_id')->constrained('jawaz_groups')->restrictOnDelete();
            $table->string('name', 500);
            $table->string('name_en', 500)->nullable();
            $table->unsignedInteger('price_1');
            $table->unsignedInteger('price_2');
            $table->unsignedInteger('price_3');
            $table->integer('sort_order')->default(0);
            $table->string('status', 20)->default('active');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['jawaz_group_id', 'sort_order']);
        });

        $this->fill();
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaz_trades');
        Schema::dropIfExists('jawaz_groups');
        Schema::dropIfExists('safaei_zones');
        Schema::dropIfExists('tariff_settings');
    }

    private function fill(): void
    {
        $data = require database_path('data/herat_tariffs.php');
        $now = now();

        DB::table('tariff_settings')->insert(array_map(
            fn (string $key, float|int $value) => ['key' => $key, 'value' => $value, 'created_at' => $now, 'updated_at' => $now],
            array_keys($data['settings']),
            array_values($data['settings']),
        ));

        foreach (array_chunk($data['safaei_zones'], 50) as $chunk) {
            DB::table('safaei_zones')->insert(array_map(
                fn (array $zone) => [
                    'district_number' => $zone[0],
                    'sort_order' => $zone[1],
                    'location' => $zone[2],
                    'commercial_grade' => $zone[3],
                    'residential_grade' => $zone[4],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                $chunk,
            ));
        }

        foreach ($data['jawaz_groups'] as [$number, $name, $nameEn, $trades]) {
            $groupId = DB::table('jawaz_groups')->insertGetId([
                'number' => $number,
                'name' => $name,
                'name_en' => $nameEn,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach (array_chunk($trades, 50) as $chunk) {
                DB::table('jawaz_trades')->insert(array_map(
                    fn (array $trade) => [
                        'jawaz_group_id' => $groupId,
                        'sort_order' => $trade[0],
                        'name' => $trade[1],
                        'name_en' => $trade[2],
                        'price_1' => $trade[3],
                        'price_2' => $trade[4],
                        'price_3' => $trade[5],
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    $chunk,
                ));
            }
        }
    }
};
