<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Env;

use Illuminate\Support\Env;
use MLL\LaravelUtils\Env\InvalidEnvException;
use MLL\LaravelUtils\Env\SafeEnv;
use MLL\LaravelUtils\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class SafeEnvTest extends TestCase
{
    private const KEY = 'ENV_TEST_DUMMY_VAR';

    protected function tearDown(): void
    {
        Env::getRepository()->clear(self::KEY);
        parent::tearDown();
    }

    private function set(string $value): void
    {
        Env::getRepository()->set(self::KEY, $value);
    }

    public function testStringReturnsValue(): void
    {
        $this->set('https://example.com');

        self::assertSame('https://example.com', SafeEnv::string(self::KEY));
    }

    public function testStringThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        SafeEnv::string(self::KEY);
    }

    public function testStringThrowsWhenEmpty(): void
    {
        $this->set('');

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a non-empty string.'));
        SafeEnv::string(self::KEY);
    }

    public function testTryStringReturnsValue(): void
    {
        $this->set('hello');

        self::assertSame('hello', SafeEnv::tryString(self::KEY));
    }

    public function testTryStringReturnsNullWhenMissing(): void
    {
        self::assertNull(SafeEnv::tryString(self::KEY));
    }

    public function testTryStringReturnsNullWhenEmpty(): void
    {
        $this->set('');

        self::assertNull(SafeEnv::tryString(self::KEY));
    }

    public function testTryStringThrowsOnBoolean(): void
    {
        $this->set('false');

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a non-empty string.'));
        SafeEnv::tryString(self::KEY);
    }

    public function testIntParsesNumericString(): void
    {
        $this->set('42');

        self::assertSame(42, SafeEnv::int(self::KEY));
    }

    public function testIntThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        SafeEnv::int(self::KEY);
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
        $this->set($value);

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a numeric string.'));
        SafeEnv::tryInt(self::KEY);
    }

    public function testTryIntReturnsValue(): void
    {
        $this->set('-7');

        self::assertSame(-7, SafeEnv::tryInt(self::KEY));
    }

    public function testTryIntReturnsNullWhenMissing(): void
    {
        self::assertNull(SafeEnv::tryInt(self::KEY));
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
        $this->set($value);

        self::assertSame($expected, SafeEnv::bool(self::KEY));
    }

    public function testBoolThrowsWhenMissing(): void
    {
        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] is missing.'));
        SafeEnv::bool(self::KEY);
    }

    public function testTryBoolReturnsNullWhenMissing(): void
    {
        self::assertNull(SafeEnv::tryBool(self::KEY));
    }

    public function testTryBoolThrowsForNonBooleanValue(): void
    {
        $this->set('yes');

        $this->expectExceptionObject(new InvalidEnvException('Environment variable [ENV_TEST_DUMMY_VAR] must be a boolean (true/false).'));
        SafeEnv::tryBool(self::KEY);
    }
}
