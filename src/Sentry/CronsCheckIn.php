<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Sentry;

use Carbon\Carbon;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Event;
use MLL\LaravelUtils\Env\SafeEnv;
use Sentry\CheckInStatus;
use Sentry\Severity;

use function Sentry\captureCheckIn;
use function Sentry\captureMessage;

/**
 * Reports each Artisan command as a Sentry cron check-in, for CronJobs scheduled outside of Laravel's scheduler.
 *
 * Commands run without the environment variable CRON_JOB_SLUG are not reported.
 *
 * @see https://docs.sentry.io/platforms/php/crons
 */
final class CronsCheckIn
{
    public const SLUG_ENV = 'CRON_JOB_SLUG';

    /** @var array<int, array{checkInID: ?string, startedAt: Carbon}> Nested commands run through Artisan::call() dispatch the events as well. */
    private static array $running = [];

    private static ?Dispatcher $registeredOn = null;

    public static function register(): void
    {
        if (! function_exists('Sentry\captureCheckIn')) {
            throw new \RuntimeException('CronsCheckIn requires sentry/sentry ^4, run: composer require sentry/sentry');
        }

        $events = Event::getFacadeRoot();
        assert($events instanceof Dispatcher);
        if (self::$registeredOn === $events) {
            return;
        }

        self::$registeredOn = $events;
        $events->listen(CommandStarting::class, self::starting(...));
        $events->listen(CommandFinished::class, self::finished(...));
    }

    private static function starting(CommandStarting $commandStarting): void
    {
        $slug = SafeEnv::tryString(self::SLUG_ENV);
        if ($slug === null) {
            return;
        }

        self::$running[] = [
            'startedAt' => Carbon::now(),
            'checkInID' => captureCheckIn(
                slug: $slug,
                status: CheckInStatus::inProgress(),
            ),
        ];
    }

    private static function finished(CommandFinished $commandFinished): void
    {
        $slug = SafeEnv::tryString(self::SLUG_ENV);
        if ($slug === null) {
            return;
        }

        $started = array_pop(self::$running);
        if ($started === null || $started['checkInID'] === null) {
            captureMessage("Missing check-in for command: {$commandFinished->command}", Severity::error());

            return;
        }

        captureCheckIn(
            slug: $slug,
            status: $commandFinished->exitCode === 0
                ? CheckInStatus::ok()
                : CheckInStatus::error(),
            duration: $started['startedAt']->diffInSeconds(absolute: true),
            checkInId: $started['checkInID'],
        );
    }
}
