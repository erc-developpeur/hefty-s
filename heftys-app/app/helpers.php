<?php

// Transforme des centimes en prix lisible : 1290 → "12,90 €"
if (! function_exists('format_price')) {
    function format_price(int $cents): string
    {
        return number_format($cents / 100, 2, ',', ' ').' €';
    }
}
