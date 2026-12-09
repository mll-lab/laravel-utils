<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Env;

use Illuminate\Support\Env;

/**
 * Typed reads of environment variables, for code that runs before or outside config.
 */
final class SafeEnv
{
    public static function string(string $key): string
    {
        $value = Env::get($key)
            ?? throw InvalidEnvException::missing($key);

        if (! is_string($value) || $value === '') {
            throw InvalidEnvException::invalidString($key);
        }

        return $value;
    }

    public static function tryString(string $key): ?string
    {
        $value = Env::get($key);
        if ($value === null || $value === '') {
            return null;
        }

        if (! is_string($value)) {
            throw InvalidEnvException::invalidString($key);
        }

        return $value;
    }

    public static function int(string $key): int
    {
        return self::tryInt($key)
            ?? throw InvalidEnvException::missing($key);
    }

    public static function tryInt(string $key): ?int
    {
        $value = Env::get($key);
        if ($value === null) {
            return null;
        }

        if (is_int($value)) {
            return $value;
        }

        if (! is_string($value)) {
            throw InvalidEnvException::invalidInt($key);
        }

        return filter_var(trim($value), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE)
            ?? throw InvalidEnvException::invalidInt($key);
    }

    public static function bool(string $key): bool
    {
        return self::tryBool($key)
            ?? throw InvalidEnvException::missing($key);
    }

    public static function tryBool(string $key): ?bool
    {
        return match (Env::get($key)) {
            null => null,
            true, 'true', '1', 1 => true,
            false, 'false', '0', 0 => false,
            default => throw InvalidEnvException::invalidBool($key),
        };
    }
}
