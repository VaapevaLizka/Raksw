<?php
declare(strict_types=1);

function toSnakeCase(string $input): string
{
    $result = '';

    for ($i = 0; $i < strlen($input); $i++) {
        if (ctype_upper($input[$i])) {
            $result .= '_' . strtolower($input[$i]);
        } else {
            $result .= $input[$i];
        }
    }

    return ltrim($result, '_');
}

echo toSnakeCase("camelCaseString") . "\n";
echo toSnakeCase("toSnakeCase") . "\n";