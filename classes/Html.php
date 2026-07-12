<?php

/**
 * Html
 * Kumpulan helper statis untuk output HTML yang aman (escaping).
 */
class Html
{
    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
