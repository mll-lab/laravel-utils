<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Sentry;

use Carbon\Carbon;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Event;
use MLL\LaravelUtils\Sentry\CronsCheckIn;
use MLL\LaravelUtils\Tests\TestCase;
use Sentry\CheckIn;
use Sentry\CheckInStatus;
use Sentry\ClientInterface;
use Sentry\Event as SentryEvent;
use Sentry\Options;
use Sentry\SentrySdk;
use Sentry\State\Hub;
use Sentry\State\HubInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

final class CronsCheckInTest extends TestCase
{
    /** @var array<int, CheckIn> */
    private array $checkIns = [];

    /** @var array<int, string> */
    private array $messages = [];

    private HubInterface $previousHub;

    protected function setUp(): void
    {
        parent::setUp();

        $this->checkIns = [];
        $this->messages = [];
        $this->previousHub = SentrySdk::getCurrentHub();
        $client = self::createStub(ClientInterface::class);
        $client->method('getOptions')->willReturn(new Options());
        $client->method('captureMessage')->willReturnCallback(function (string $message): null {
            $this->messages[] = $message;

            return null;
        });
        $client->method('captureEvent')->willReturnCallback(function (SentryEvent $event): null {
            $checkIn = $event->getCheckIn();
            if ($checkIn instanceof CheckIn) {
                $this->checkIns[] = $checkIn;
            }

            return null;
        });
        SentrySdk::setCurrentHub(new Hub($client));

        CronsCheckIn::register();
    }

    protected function tearDown(): void
    {
        Env::getRepository()->clear(CronsCheckIn::SLUG_ENV);
        Carbon::setTestNow();
        SentrySdk::setCurrentHub($this->previousHub);

        parent::tearDown();
    }

    public function testChecksInStartAndFinishWithSlug(): void
    {
        $this->setSlug('nightly-job');

        $this->dispatchCommand(exitCode: 0);

        self::assertCount(2, $this->checkIns);
        [$started, $finished] = $this->checkIns;
        self::assertSame('nightly-job', $started->getMonitorSlug());
        self::assertEquals(CheckInStatus::inProgress(), $started->getStatus());
        self::assertSame($started->getId(), $finished->getId());
        self::assertEquals(CheckInStatus::ok(), $finished->getStatus());
    }

    public function testReportsErrorOnNonZeroExitCode(): void
    {
        $this->setSlug('nightly-job');

        $this->dispatchCommand(exitCode: 1);

        self::assertCount(2, $this->checkIns);
        self::assertEquals(CheckInStatus::error(), $this->checkIns[1]->getStatus());
    }

    public function testIgnoresCommandsWithoutSlug(): void
    {
        $this->dispatchCommand(exitCode: 0);

        self::assertSame([], $this->checkIns);
    }

    public function testClosesOuterCheckInAfterNestedCommand(): void
    {
        $this->setSlug('nightly-job');
        $input = new ArrayInput([]);

        Event::dispatch(new CommandStarting('outer', $input, new NullOutput()));
        Event::dispatch(new CommandStarting('inner', $input, new NullOutput()));
        Event::dispatch(new CommandFinished('inner', $input, new NullOutput(), 0));
        Event::dispatch(new CommandFinished('outer', $input, new NullOutput(), 1));

        self::assertCount(4, $this->checkIns);
        self::assertSame($this->checkIns[1]->getId(), $this->checkIns[2]->getId());
        self::assertSame($this->checkIns[0]->getId(), $this->checkIns[3]->getId());
        self::assertEquals(CheckInStatus::error(), $this->checkIns[3]->getStatus());
    }

    public function testRegisteringTwiceChecksInOnce(): void
    {
        CronsCheckIn::register();
        $this->setSlug('nightly-job');

        $this->dispatchCommand(exitCode: 0);

        self::assertCount(2, $this->checkIns);
    }

    public function testReportsDuration(): void
    {
        $this->setSlug('nightly-job');
        $input = new ArrayInput([]);
        Carbon::setTestNow('2026-01-01 00:00:00');

        Event::dispatch(new CommandStarting('foo', $input, new NullOutput()));
        Carbon::setTestNow('2026-01-01 00:00:05');
        Event::dispatch(new CommandFinished('foo', $input, new NullOutput(), 0));

        // Carbon 2 measures int seconds, Carbon 3 float
        self::assertSame(5.0, (float) $this->checkIns[1]->getDuration());
    }

    public function testReportsFinishWithoutStart(): void
    {
        $this->setSlug('nightly-job');

        Event::dispatch(new CommandFinished('foo', new ArrayInput([]), new NullOutput(), 0));

        self::assertSame([], $this->checkIns);
        self::assertSame(['Missing check-in for command: foo'], $this->messages);
    }

    private function setSlug(string $slug): void
    {
        Env::getRepository()->set(CronsCheckIn::SLUG_ENV, $slug);
    }

    private function dispatchCommand(int $exitCode): void
    {
        $input = new ArrayInput([]);

        Event::dispatch(new CommandStarting('foo', $input, new NullOutput()));
        Event::dispatch(new CommandFinished('foo', $input, new NullOutput(), $exitCode));
    }
}
