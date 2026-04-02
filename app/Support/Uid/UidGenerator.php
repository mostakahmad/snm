<?php

namespace App\Support\Uid;

use Illuminate\Support\Str;

class UidGenerator
{
    public static function make(string $prefix, int $randomLength = 8): string
    {
        $prefix = Str::upper(trim($prefix));
        $ym = now()->format('ym');
        $rand = Str::upper(Str::random($randomLength));

        return "{$prefix}-{$ym}-{$rand}";
    }
}

