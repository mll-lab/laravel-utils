<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Env;

final class InvalidEnvException extends \RuntimeException
{
    public static function missing(string $key): self
    {
        return new self("Environment variable [{$key}] is missing.");
    }

    public static function invalidString(string $key): self
    {
        return new self("Environment variable [{$key}] must be a non-empty string.");
    }

    public static function invalidInt(string $key): self
    {
        return new self("Environment variable [{$key}] must be a numeric string.");
    }

    public static function invalidBool(string $key): self
    {
        return new self("Environment variable [{$key}] must be a boolean (true/false).");
    }
}
