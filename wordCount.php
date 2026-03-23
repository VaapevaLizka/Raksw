<?php
declare(strict_types=1);

function wordCount(string $text): array
{
    $words = explode(' ', $text);
    $result = [];

    foreach ($words as $word) {
        if ($word === '')
            continue;
        if (isset($result[$word])) {
            $result[$word]++;
        } else {
            $result[$word] = 1;
        }
    }

    return $result;
}

var_dump(wordCount("hello world hello"));