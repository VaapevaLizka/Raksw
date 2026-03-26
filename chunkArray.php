<?php
declare(strict_types=1);

function chunkArray(array $items, int $size): array
{
    $result = [];
    $chunk = [];
    $count = 0;

    foreach ($items as $item) {
        $chunk[] = $item;
        $count++;

        if ($count === $size) {
            $result[] = $chunk;
            $chunk = [];
            $count = 0;
        }
    }
    if (!empty($chunk)) {
        $result[] = $chunk;
    }
    return $result;
}

var_dump(chunkArray([1, 2, 3, 4, 5], 2));