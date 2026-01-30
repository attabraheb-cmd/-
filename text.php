<?php
function slugify(string $text): string
{
    $text = preg_replace('/[^\\p{L}\\p{N}]+/u', '-', $text);
    $text = iconv('UTF-8', 'UTF-8//TRANSLIT', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim(strtolower($text), '-');
}
