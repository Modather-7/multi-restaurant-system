<?php

namespace App\Helpers;
use NumberFormatter;

class Currency
{
    public static function format($amount, $currency = null)
    {
        $formatter = new NumberFormatter('en_US', NumberFormatter::CURRENCY);
        if($currency === null){
            $currency = config('app.currency', 'EGP');
        }
        $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, $currency);
        $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 0);

        return $formatter->formatCurrency($amount, $currency);
    }
}
