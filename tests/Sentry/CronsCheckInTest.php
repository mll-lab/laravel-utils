<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Sentry;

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
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

final class CronsCheckInTest extends TestCase
{
    /** @var array<int, CheckIn> */
    private array $checkIns = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->checkIns = [];
        $client = self::createStub(ClientInterface::class);
        $client->method('getOptions')->willReturn(new Options());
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
