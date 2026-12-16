<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\PHPStan;

use Illuminate\Console\Application as ConsoleApplication;
use PHPStan\Analyser\Analyser;
use PHPStan\Analyser\Error;
use PHPStan\File\FileHelper;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Built like https://github.com/larastan/larastan/blob/e01fd6ad60c659b735816c21a14df0a3cbca7dbe/tests/Integration/IntegrationTest.php.
 */
final class PHPStanExtensionTest extends PHPStanTestCase
{
    /** @return iterable<array{0: string, 1?: array<int, array<int, string>>}> */
    public static function dataIntegrationTests(): iterable
    {
        self::getContainer();
        ConsoleApplication::forgetBootstrappers();

        yield [__DIR__ . '/data/builder.php', [
            6 => ['Calling Illuminate\Database\Eloquent\Builder::create() (as App\Models\User::create()) is forbidden, creating or filling models through arrays prevents static validation from working.'],
            7 => ['Calling Illuminate\Database\Eloquent\Builder::create() (as App\Models\User::create()) is forbidden, creating or filling models through arrays prevents static validation from working.'],
        ]];

        yield [__DIR__ . '/data/config.php', [
            3 => ['Calling config() is forbidden, it is not type safe.'],
            4 => [
                'Calling Illuminate\Contracts\Config\Repository::get() (as Illuminate\Config\Repository::get()) is forbidden, it is not type safe.',
                'Calling config() is forbidden, it is not type safe.',
            ],
        ]];

        yield [__DIR__ . '/data/factory.php', [
            6 => ['Calling Illuminate\Database\Eloquent\Factories\Factory::createOne() (as Database\Factories\UserFactory::createOne()) is forbidden, creating or filling models through arrays prevents static validation from working.'],
            7 => ['Calling Illuminate\Database\Eloquent\Factories\Factory::createOne() (as Database\Factories\UserFactory::createOne()) is forbidden, creating or filling models through arrays prevents static validation from working.'],
            13 => ['Calling Illuminate\Database\Eloquent\Factories\HasFactory::factory() (as App\Models\User::factory()) is forbidden, passing arguments to factory() is a hidden alternative to the fluent factory methods.'],
            14 => ['Calling Illuminate\Database\Eloquent\Factories\HasFactory::factory() (as App\Models\User::factory()) is forbidden, passing arguments to factory() is a hidden alternative to the fluent factory methods.'],
            15 => ['Calling Illuminate\Database\Eloquent\Factories\HasFactory::factory() (as App\Models\User::factory()) is forbidden, passing arguments to factory() is a hidden alternative to the fluent factory methods.'],
            16 => ['Calling Illuminate\Database\Eloquent\Factories\HasFactory::factory() (as App\Models\User::factory()) is forbidden, passing arguments to factory() is a hidden alternative to the fluent factory methods.'],
        ]];

        yield [__DIR__ . '/data/functions.php', [
            3 => ['Calling optional() is forbidden, it undermines type safety.'],
            4 => ['Calling getenv() is forbidden, it does not consider the .env file.'],
            5 => ['Calling resolve() is forbidden, it is an alias for app().'],
        ]];

        yield [__DIR__ . '/data/model.php', [
            6 => ['Calling Illuminate\Database\Eloquent\Model::update() (as App\Models\User::update()) is forbidden, it assigns attributes through an array and is not type safe, without parameters it is like save().'],
            7 => ['Calling Illuminate\Database\Eloquent\Model::update() (as App\Models\User::update()) is forbidden, it assigns attributes through an array and is not type safe, without parameters it is like save().'],
        ]];

        yield [__DIR__ . '/data/notifications.php', [
            3 => ['Namespace Illuminate\\Notifications\\Notifiable is forbidden, notifications duplicate mailables and need a notifiable wrapper for plain addresses. [Illuminate\\Notifications\\Notifiable matches Illuminate\\Notifications\\*]'],
            4 => ['Namespace Illuminate\\Notifications\\Notification is forbidden, notifications duplicate mailables and need a notifiable wrapper for plain addresses. [Illuminate\\Notifications\\Notification matches Illuminate\\Notifications\\*]'],
            8 => ['Trait Illuminate\\Notifications\\Notifiable is forbidden, notifications duplicate mailables and need a notifiable wrapper for plain addresses. [Illuminate\\Notifications\\Notifiable matches Illuminate\\Notifications\\*]'],
            11 => ['Class Illuminate\\Notifications\\Notification is forbidden, notifications duplicate mailables and need a notifiable wrapper for plain addresses. [Illuminate\\Notifications\\Notification matches Illuminate\\Notifications\\*]'],
            13 => ['Class Illuminate\\Support\\Facades\\Notification is forbidden, notifications duplicate mailables and need a notifiable wrapper for plain addresses.'],
        ]];

        yield [__DIR__ . '/data/http.php', [
            3 => ['Namespace GuzzleHttp\\Client is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().'],
            4 => ['Namespace GuzzleHttp\\ClientInterface is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().'],
            5 => ['Namespace Spawnia\\Sailor\\Client\\Guzzle is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().'],
            10 => ['Interface GuzzleHttp\\ClientInterface is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().'],
            14 => ['Class GuzzleHttp\\Client is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().'],
            16 => [
                'Class Spawnia\\Sailor\\Client\\Guzzle is forbidden, it waits forever by default and is invisible to Http::fake() and Http::preventStrayRequests().',
                'Instantiated class Spawnia\\Sailor\\Client\\Guzzle not found.',
            ],
        ]];

        yield [__DIR__ . '/data/collection.php', [
            11 => ['Calling Illuminate\Support\Collection::keyBy() is forbidden, because string keys are not type safe.'],
            12 => ['Calling Illuminate\Support\Collection::sortBy() is forbidden, because string keys are not type safe.'],
            13 => ['Calling Illuminate\Support\Collection::sortByDesc() is forbidden, because string keys are not type safe.'],
            14 => ['Calling Illuminate\Support\Collection::groupBy() is forbidden, because string keys are not type safe.'],
            15 => ['Calling Illuminate\Support\Collection::firstWhere() is forbidden, because string keys are not type safe.'],
            16 => ['Calling Illuminate\Support\Collection::pluck() is forbidden, because it is not type safe.'],
            19 => ['Calling Illuminate\Support\Collection::keyBy() (as Illuminate\Database\Eloquent\Collection::keyBy()) is forbidden, because string keys are not type safe.'],
            20 => ['Calling Illuminate\Support\Collection::sortBy() (as Illuminate\Database\Eloquent\Collection::sortBy()) is forbidden, because string keys are not type safe.'],
            21 => ['Calling Illuminate\Support\Collection::sortByDesc() (as Illuminate\Database\Eloquent\Collection::sortByDesc()) is forbidden, because string keys are not type safe.'],
            22 => ['Calling Illuminate\Support\Collection::groupBy() (as Illuminate\Database\Eloquent\Collection::groupBy()) is forbidden, because string keys are not type safe.'],
            23 => ['Calling Illuminate\Support\Collection::firstWhere() (as Illuminate\Database\Eloquent\Collection::firstWhere()) is forbidden, because string keys are not type safe.'],
            24 => ['Calling Illuminate\Database\Eloquent\Collection::pluck() is forbidden, because it is not type safe.'],
            47 => ['Calling Illuminate\Support\Collection::concat() is forbidden, it is always replaceable by spread construction, which reads symmetrically.'],
            48 => ['Calling Illuminate\Support\Collection::concat() (as Illuminate\Database\Eloquent\Collection::concat()) is forbidden, it is always replaceable by spread construction, which reads symmetrically.'],
        ]];
    }

    /** @param array<int, array<int, string>> $expectedErrors */
    #[DataProvider('dataIntegrationTests')]
    public function testIntegration(string $file, ?array $expectedErrors = null): void
    {
        $errors = $this->runAnalyse($file);

        if ($expectedErrors === null) {
            $this->assertNoErrors($errors);
        } else {
            if (count($expectedErrors) > 0) {
                self::assertNotEmpty($errors);
            }

            $this->assertSameErrorMessages($expectedErrors, $errors);
        }
    }

    /**
     * @see https://github.com/phpstan/phpstan-src/blob/c9772621c0bd6eab7e02fdaa03714bea239b372d/tests/PHPStan/Analyser/AnalyserIntegrationTest.php#L604-L622
     * @see https://github.com/phpstan/phpstan/discussions/6888#discussioncomment-2423613
     *
     * @param string[]|null $allAnalysedFiles
     *
     * @throws \Throwable
     *
     * @return Error[]
     */
    private function runAnalyse(string $file, ?array $allAnalysedFiles = null): array
    {
        $file = $this->getFileHelper()->normalizePath($file);

        /** @var Analyser $analyser */
        $analyser = self::getContainer()->getByType(Analyser::class); // @phpstan-ignore-line

        /** @var FileHelper $fileHelper */
        $fileHelper = self::getContainer()->getByType(FileHelper::class);

        $errors = $analyser->analyse([$file], null, null, true, $allAnalysedFiles)->getErrors(); // @phpstan-ignore-line

        foreach ($errors as $error) {
            self::assertSame($fileHelper->normalizePath($file), $error->getFilePath());
        }

        return $errors;
    }

    /**
     *  @param array<int, array<int, string>> $expectedErrors
     *  @param Error[]                        $errors
     */
    private function assertSameErrorMessages(array $expectedErrors, array $errors): void
    {
        $errorLines = array_map(static fn (Error $error): int => $error->getLine() ?? 0, $errors);
        self::assertEqualsCanonicalizing(array_keys($expectedErrors), array_values(array_unique($errorLines)));

        foreach ($errors as $error) {
            $errorLine = $error->getLine() ?? 0;

            self::assertContains($error->getMessage(), $expectedErrors[$errorLine], sprintf("Unexpected error \"%s\" at line %d.\n\nExpected \"%s\"", $error->getMessage(), $errorLine, implode("\n\t", $expectedErrors[$errorLine])));
        }
    }

    /** @return string[] */
    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__ . '/../../vendor/larastan/larastan/extension.neon',
            __DIR__ . '/../../vendor/spaze/phpstan-disallowed-calls/extension.neon',
            __DIR__ . '/../../rules.neon',
        ];
    }
}
