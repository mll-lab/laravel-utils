# laravel-utils

[![Validate](https://github.com/mll-lab/laravel-utils/actions/workflows/validate.yml/badge.svg)](https://github.com/mll-lab/laravel-utils/actions)
[![Code Coverage](https://codecov.io/gh/mll-lab/laravel-utils/branch/master/graph/badge.svg)](https://codecov.io/gh/mll-lab/laravel-utils)

[![Latest Stable Version](https://poser.pugx.org/mll-lab/laravel-utils/v/stable)](https://packagist.org/packages/mll-lab/laravel-utils)
[![Total Downloads](https://poser.pugx.org/mll-lab/laravel-utils/downloads)](https://packagist.org/packages/mll-lab/laravel-utils)

Shared Laravel utilities of MLL

## Installation

Install through composer

```sh
composer require mll-lab/laravel-utils
```

## Usage

See [tests](tests).

### Autoincrement

Allows the creation of incrementing IDs without actually using autoincrement.

Extend the class [`Autoincrement`](src/Database/Autoincrement.php) with a descriptive name for your ID.

```php
use MLL\LaravelUtils\Database\Autoincrement;

final class MaxFooID extends Autoincrement
{
    public static function name(): string
    {
        return 'max_foo_id';
    }
}
```

Generate a migration and call the `createTable()` method in it:

```php
public function up(): void
{
    MaxFooID::createTable();
}
```

To use this ID in your model, set `$incrementing` to false and assign the ID to your model in the `booted()` method:

```php
public $incrementing = false;

protected static function booted(): void
{
    self::creating(function (self $instance): void {
        $instance->id ??= MaxFooID::next();
    });
```

### Conditional Migrations

To run a migration conditionally, implement the `MLL\LaravelUtils\Database\ConditionalMigration`
interface and its `->shouldRun()` method in your migration:

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use MLL\LaravelUtils\Database\ConditionalMigration

return new class extends Migration implements ConditionalMigration {
    public function up(): void
    {
        // Something that would put intense strain on the database
    }

    public function shouldRun(): bool
    {
        $currentHour = Carbon::now()->hour;

        // Only run between 01:00 and 03:00
        return $currentHour > 1 && $currentHour < 3;
    }
};
```

### Migrate Check

The `migrate:check` command compares migration files against the migrations table and reports
any truly pending migrations. Unlike other implementations, it is aware of `ConditionalMigration`:
migrations where `shouldRun()` returns `false` are not reported as pending.

```sh
php artisan migrate:check
```

Use `--path` to check a specific migration directory:

```sh
php artisan migrate:check --path=vendor/mll-lab/laravel-utils/migrations
```

Returns exit code `0` when no migrations are pending, exit code `1` otherwise.

### Flattening collections

`CollectionUtils::flattenOnce()` flattens a collection by one level.
The PHPStan extension in [`extension.neon`](extension.neon) infers its precise return type.
It keeps element types that are not certainly iterable, such as Eloquent models, although a subclass that implements `Traversable` would be flattened at runtime.
Without the extension, those element types become `mixed`.

PHPStan loads [`extension.neon`](extension.neon) and [`rules.neon`](rules.neon) through [phpstan/extension-installer](https://github.com/phpstan/extension-installer), or you include them yourself.

### Typed config reads

The PHPStan rules in [`rules.neon`](rules.neon) forbid reading config through `config('key')` or `config()->get()`.
Use the typed getters of `Illuminate\Support\Facades\Config` instead, such as `Config::string()` or `Config::integer()`.
They throw on `null`, so read a key that may hold `null` with `ConfigUtils::tryString()`:

```php
use MLL\LaravelUtils\Config\ConfigUtils;

$slug = ConfigUtils::tryString('cron-job.slug');
```

### Typed env reads

Read environment variables outside config, such as in `sailor.php`, with `SafeEnv`.
A missing or malformed value throws `InvalidEnvException`.
The `try*` getters return `null` for an unset variable:

```php
use MLL\LaravelUtils\Env\SafeEnv;

$url = SafeEnv::string('LIMES_API_URL');
$port = SafeEnv::tryInt('METRICS_PORT');
$readonly = SafeEnv::bool('DB_READONLY');
```

### Strict Stubs

To continually keep your stubs updated with the latest and greatest from this package,
add `/stubs` to your `.gitignore` and add the following to your `composer.json`:

```diff
    "scripts": {
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate",
+           "@php artisan vendor:publish --tag=strict-stubs --force"
        ]
    }
```

### Repeating a model state

Setting a model to its current state does nothing by default.
To make a state repeatable, allow a transition from the state to itself in the `config()` of your abstract state class:

```php
public static function config(): StateConfig
{
    return (new StateConfig())
        ->allowTransition(Prepared::class, Prepared::class);
}
```

Setting the current state again then runs that transition and saves the state manager, although the state name it stores stays the same.

### Queued mails

Extend `MLL\LaravelUtils\Mail\RobustQueueableMailable` to queue a mail on the queue `mail`.
It retries for a day, up to 30 minutes apart, so mails survive a mail server outage of several hours.
An attempt times out after 60 seconds, which Laravel enforces with the `pcntl` extension.
Set the mail transport's timeout well below that, e.g. 15 seconds, so an unresponsive mail server throws and the attempt is retried after the backoff.
Run a worker for that queue, and for any queue a subclass sets, on a connection whose `retry_after` is a little above 60 seconds, e.g. 90.
Above 60 seconds, no second worker picks up an attempt that is still running.
A short `retry_after` brings an attempt the worker killed back within minutes, long before `retryUntil()` passes.
Mails queued before the upgrade still run with the worker's `--timeout`, so keep that below `retry_after` until they are sent.
The connection must read the database and table the mails are queued in, here those of the default `database` connection:

```php
// config/queue.php
'database-mail' => [
    'driver' => 'database',
    'table' => 'jobs',
    'queue' => 'mail',
    'retry_after' => 90,
],
```

```sh
php artisan queue:work database-mail --queue=mail
```

The PHPStan rules in [`rules.neon`](rules.neon) forbid Laravel notifications.
Use such a mailable instead.

### Logging outgoing HTTP requests

Register `MLL\LaravelUtils\Http\LogOutgoingRequests` in a service provider to log every attempt of the `Http` client, failed ones included:

```php
public function boot(): void
{
    \MLL\LaravelUtils\Http\LogOutgoingRequests::register();
}
```

Each line has the message `Outgoing HTTP request` and the context `method`, `host`, `path`, `status`, `seconds`, `connect_seconds`, `timeout`, `connect_timeout` and `curl_error`.
It leaves out the query, credentials, bodies and error messages, since they may carry secrets.
Unit tests log nothing.

### Sentry cron check-ins

Register `MLL\LaravelUtils\Sentry\CronsCheckIn` to report every Artisan command as a [Sentry cron check-in](https://docs.sentry.io/platforms/php/crons).
It suits CronJobs that something else schedules, such as Kubernetes, where Laravel's scheduler integration does not apply.
It requires `sentry/sentry`, which is optional and only needed once you call `register()`.
Call it once per application:

```php
public function boot(): void
{
    \MLL\LaravelUtils\Sentry\CronsCheckIn::register();
}
```

The check-in slug is the environment variable `CRON_JOB_SLUG`, so the CronJob sets it and the application needs no configuration.
Commands run without it are not reported.
Reports use the check-in `in_progress`, then `ok` or `error` depending on the exit code, with the duration.

## Changelog

See [`CHANGELOG.md`](CHANGELOG.md).

## Contributing

See [`CONTRIBUTING.md`](.github/CONTRIBUTING.md).

## License

This package is licensed using the MIT License.
