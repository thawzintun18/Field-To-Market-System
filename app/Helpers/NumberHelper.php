<?php

if (!function_exists('enToMmNumber')) {

    function enToMmNumber($number)
    {
        $enNumbers = [
            '0', '1', '2', '3', '4',
            '5', '6', '7', '8', '9'
        ];

        $mmNumbers = [
            '၀', '၁', '၂', '၃', '၄',
            '၅', '၆', '၇', '၈', '၉'
        ];

        return str_replace(
            $enNumbers,
            $mmNumbers,
            (string) $number
        );
    }
}
