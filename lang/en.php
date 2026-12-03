<?php
/**
 * English – the source language.
 * Strings in the code are already in English, so 'strings' stays empty.
 * Only locale settings live here. Copy this file to start a new language
 * and run `php tools/i18n-check.php --stub xx` to get the list of strings.
 */
return [
    'meta' => [
        'name'           => 'English',
        'date'           => 'M j, Y',        // PHP date() format
        'datetime'       => 'M j, Y H:i',
        'decimal'        => '.',
        'thousands'      => ',',
        'currency_before'=> false,           // true: "EUR 1,500.00", false: "1,500.00 EUR"
        'week_start'     => 1,               // 1 = Monday, 0 = Sunday
        'months'         => ['January', 'February', 'March', 'April', 'May', 'June', 'July',
                             'August', 'September', 'October', 'November', 'December'],
        'weekdays_short' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], // Monday first
    ],
    'strings' => [],
];
