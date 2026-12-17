<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Sentry;

use Carbon\Carbon;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Event;
use MLL\LaravelUtils\Env\SafeEnv;
use Sentry\CheckInStatus;
use Sentry\Severity;

use function Sentry\captureCheckIn;
use function Sentry\captureMessage;

/**
 * Reports each Artisan command as a Sentry cron check-in, for CronJobs scheduled outside of Laravel's scheduler.
 *
 * Requires sentry/sentry, which is only loaded once register() is called.
 * Commands run without the environment variable CRON_JOB_SLUG are not reported.
 *
 * @see https://docs.sentry.io/platforms/php/crons
 */
final class CronsCheckIn
{
    public const SLUG_ENV = 'CRON_JOB_SLUG';

    private static ?string $checkInID = null;

    private static ?Carbon $startedAt = null;

    public static function register(): void
    {
        Event::listen(CommandStarting::class, self::starting(...));
        Event::listen(CommandFinished::class, self::finished(...));
    }

    public static function starting(CommandStarting $commandStarting): void
    {
        $slug = SafeEnv::tryString(self::SLUG_ENV);
        if ($slug === null) {
            return;
        }

        self::$startedAt = Carbon::now();
        self::$checkInID = captureCheckIn(
            slug: $slug,
            status: CheckInStatus::inProgress(),
        );
    }

    public static function finished(CommandFinished $commandFinished): void
    {
        $slug = SafeEnv::tryString(self::SLUG_ENV);
        if ($slug === null) {
            return;
        }

        $startedAt = self::$startedAt;
        if (! $startedAt instanceof Carbon) {
            captureMessage("Missing start time for command: {$commandFinished->command}", Severity::error());

            return;
        }

        $checkInID = self::$checkInID;
        if ($checkInID === null) {
            captureMessage("Missing check-in ID for command: {$commandFinished->command}", Severity::error());

            return;
        }

        captureCheckIn(
            slug: $slug,
            status: $commandFinished->exitCode === 0
                ? CheckInStatus::ok()
                : CheckInStatus::error(),
            duration: $startedAt->diffInSeconds(absolute: true),
            checkInId: $checkInID,
        );
    }
}
