<?php

declare(strict_types=1);

namespace Banyan\FilamentMediaLibrary\Support;

/**
 * Narrow Filament action/form payloads to string-keyed arrays.
 *
 * Filament types submitted data as plain `array`. Level 10 needs
 * `array<string, mixed>` before those values are passed into typed helpers.
 */
final class FormPayload
{
    /**
     * @param  array<mixed>  $data
     * @return array<string, mixed>
     */
    public static function of(array $data): array
    {
        $payload = [];

        foreach ($data as $key => $value) {
            if (is_string($key)) {
                $payload[$key] = $value;
            }
        }

        return $payload;
    }

    /**
     * A string field from a form payload, or `$default` when it is missing or not a string.
     *
     * @param  array<mixed>  $data
     */
    public static function string(array $data, string $key, string $default = ''): string
    {
        $value = self::of($data)[$key] ?? $default;

        return is_string($value) ? $value : $default;
    }
}
