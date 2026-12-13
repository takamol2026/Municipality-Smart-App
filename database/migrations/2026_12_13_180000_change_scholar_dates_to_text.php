<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Morilog\Jalali\Jalalian;

return new class extends Migration
{
    public function up(): void
    {
        $rows = DB::table('scholars')->select('id', 'birth_date', 'death_date')->get();

        Schema::table('scholars', function (Blueprint $table) {
            $table->string('birth_date')->nullable()->change();
            $table->string('death_date')->nullable()->change();
        });

        foreach ($rows as $row) {
            DB::table('scholars')->where('id', $row->id)->update([
                'birth_date' => $this->toJalaliText($row->birth_date),
                'death_date' => $this->toJalaliText($row->death_date),
            ]);
        }
    }

    public function down(): void
    {
        $rows = DB::table('scholars')->select('id', 'birth_date', 'death_date')->get();

        foreach ($rows as $row) {
            DB::table('scholars')->where('id', $row->id)->update([
                'birth_date' => $this->toGregorianOrNull($row->birth_date),
                'death_date' => $this->toGregorianOrNull($row->death_date),
            ]);
        }

        Schema::table('scholars', function (Blueprint $table) {
            $table->date('birth_date')->nullable()->change();
            $table->date('death_date')->nullable()->change();
        });
    }

    private function toJalaliText(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        try {
            return Jalalian::fromCarbon(Carbon::parse($value))->format('Y/m/d');
        } catch (Throwable) {
            return trim((string) $value);
        }
    }

    private function toGregorianOrNull(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = trim((string) $value);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
            return $value;
        }

        if (preg_match('/^(?<year>\d{4})[\/\-](?<month>\d{1,2})[\/\-](?<day>\d{1,2})$/', $value, $matches) !== 1) {
            return null;
        }

        $normalized = sprintf('%04d/%02d/%02d', $matches['year'], $matches['month'], $matches['day']);

        try {
            if ((int) $matches['year'] < 1700) {
                return Jalalian::fromFormat('Y/m/d', $normalized)->toCarbon()->format('Y-m-d');
            }

            return Carbon::createFromFormat('!Y/m/d', $normalized)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }
};
