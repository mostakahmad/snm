<?php

namespace App\Support\NumberSeries;

interface NumberSeries
{
    public function next(string $key, string $prefix, ?string $date = null): string;
}

