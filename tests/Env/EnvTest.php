<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Env;

use Illuminate\Support\Env as LaravelEnv;
use MLL\LaravelUtils\Env\Env;
use MLL\LaravelUtils\Env\InvalidEnvException;
use MLL\LaravelUtils\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class EnvTest extends TestCase
{
    private const KEY = 'ENV_TEST_DUMMY_VAR';

    protected function tearDown(): void
    {
        LaravelEnv::getRepository()->clear(self::KEY);
        parent::tearDown();
    }

    private static function set(string $value): void
    {
        LaravelEnv::getRepository()->set(self::KEY, $value);
    }

    public function testStringReturnsValue(): void
    {
        self::set('https://example.com');

        self::assertSame('https://example.com', Env::string(self::KEY));
    }

    public function testStringThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        Env::string(self::KEY);
    }

    public function testStringThrowsWhenEmpty(): void
    {
        self::set('');

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a non-empty string.'));
        Env::string(self::KEY);
    }

    public function testTryStringReturnsValue(): void
    {
        self::set('hello');

        self::assertSame('hello', Env::tryString(self::KEY));
    }

    public function testTryStringReturnsNullWhenMissing(): void
    {
        self::assertNull(Env::tryString(self::KEY));
    }

    public function testTryStringReturnsNullWhenEmpty(): void
    {
        self::set('');

        self::assertNull(Env::tryString(self::KEY));
    }

    public function testIntParsesNumericString(): void
    {
        self::set('42');

        self::assertSame(42, Env::int(self::KEY));
    }

    public function testIntThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        Env::int(self::KEY);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidInts(): iterable
    {
        yield 'empty' => [''];
        yield 'word' => ['abc'];
        yield 'decimal' => ['1.5'];
    }

    #[DataProvider('invalidInts')]
    public function testTryIntThrowsForInvalidValue(string $value): void
    {
        self::set($value);

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a numeric string.'));
        Env::tryInt(self::KEY);
    }

    public function testTryIntReturnsValue(): void
    {
        self::set('-7');

        self::assertSame(-7, Env::tryInt(self::KEY));
    }

    public function testTryIntReturnsNullWhenMissing(): void
    {
        self::assertNull(Env::tryInt(self::KEY));
    }

    /** @return iterable<string, array{string, bool}> */
    public static function bools(): iterable
    {
        yield 'true' => ['true', true];
        yield 'false' => ['false', false];
        yield 'one' => ['1', true];
        yield 'zero' => ['0', false];
    }

    #[DataProvider('bools')]
    public function testBool(string $value, bool $expected): void
    {
        self::set($value);

        self::assertSame($expected, Env::bool(self::KEY));
    }

    public function testBoolThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        Env::bool(self::KEY);
    }

    public function testTryBoolReturnsNullWhenMissing(): void
    {
        self::assertNull(Env::tryBool(self::KEY));
    }

    public function testTryBoolThrowsForNonBooleanValue(): void
    {
        self::set('yes');

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a boolean (true/false).'));
        Env::tryBool(self::KEY);
    }
}
