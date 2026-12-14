<?php

/**
 * Shim PHP WASI (Wasmer Edge): mbstring di sana tidak menyediakan mb_split,
 * sedangkan Illuminate\Support\Str::studly() memakainya.
 */
if (! function_exists('mb_split')) {
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        $result = preg_split('/'.$pattern.'/u', $string, $limit);

        return $result === false ? false : $result;
    }
}
