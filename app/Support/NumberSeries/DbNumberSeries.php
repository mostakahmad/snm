<?php

namespace App\Support\NumberSeries;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DbNumberSeries implements NumberSeries
{
    public function next(string $key, string $prefix, ?string $date = null): string
    {
        $date ??= now()->toDateString();
        $ymd = Str::of($date)->replace('-', '')->toString(); // YYYYMMDD

        return DB::transaction(function () use ($key, $prefix, $ymd): string {
            $row = DB::table('number_series')
                ->where('series_key', $key)
                ->where('series_date', $ymd)
                ->lockForUpdate()
                ->first();

            if (! $row) {
                DB::table('number_series')->insert([
                    'series_key' => $key,
                    'series_date' => $ymd,
                    'current_value' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $seq = 1;
            } else {
                $seq = ((int) $row->current_value) + 1;

                DB::table('number_series')
                    ->where('series_key', $key)
                    ->where('series_date', $ymd)
                    ->update([
                        'current_value' => $seq,
                        'updated_at' => now(),
                    ]);
            }

            return sprintf('%s-%s-%05d', Str::upper($prefix), $ymd, $seq);
        });
    }
}

