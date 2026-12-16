<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Http;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\TransferStats;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use MLL\LaravelUtils\Http\LogOutgoingRequests;
use MLL\LaravelUtils\Tests\TestCase;
use Mockery\MockInterface;
use Psr\Http\Message\RequestInterface;

final class LogOutgoingRequestsTest extends TestCase
{
    public function testLogsResponseWithConfiguredTimeoutsButNoQueryOrCredentials(): void
    {
        $log = $this->spyLog();
        Http::globalMiddleware(new LogOutgoingRequests());
        Http::fake(['*' => Http::response(status: 204)]);

        Http::timeout(120)->post('http://user:secret@device.test:5217/api/defrag?ticket=secret');

        $log->shouldHaveReceived('info')->with(LogOutgoingRequests::MESSAGE, [
            'method' => 'POST',
            'host' => 'device.test:5217',
            'path' => '/api/defrag',
            'status' => 204,
            'seconds' => null,
            'connect_seconds' => null,
            'timeout' => 120,
            'connect_timeout' => 10,
            'curl_error' => null,
        ])->once();
    }

    public function testLogsTimeoutAndKeepsPreviousOnStats(): void
    {
        $log = $this->spyLog();
        $curlErrorOperationTimedOut = 28;
        $request = new Request('POST', 'https://service.test/graphql');
        $previousTransferStats = null;

        $handler = (new LogOutgoingRequests())(static function (RequestInterface $request, array $options) use ($curlErrorOperationTimedOut): PromiseInterface {
            $onStats = $options[RequestOptions::ON_STATS];
            assert(is_callable($onStats), 'The middleware installs on_stats.');
            $onStats(new TransferStats(
                request: $request,
                response: null,
                transferTime: 30.001,
                handlerErrorData: $curlErrorOperationTimedOut,
                handlerStats: ['connect_time' => 0.002],
            ));

            return Create::rejectionFor('timed out');
        });
        $handler($request, [
            RequestOptions::TIMEOUT => 30,
            RequestOptions::CONNECT_TIMEOUT => 10,
            RequestOptions::ON_STATS => static function (TransferStats $transferStats) use (&$previousTransferStats): void {
                $previousTransferStats = $transferStats;
            },
        ]);

        $log->shouldHaveReceived('info')->with(LogOutgoingRequests::MESSAGE, [
            'method' => 'POST',
            'host' => 'service.test',
            'path' => '/graphql',
            'status' => null,
            'seconds' => 30.001,
            'connect_seconds' => 0.002,
            'timeout' => 30,
            'connect_timeout' => 10,
            'curl_error' => 28,
        ])->once();
        self::assertInstanceOf(TransferStats::class, $previousTransferStats);
    }

    public function testRegisterSkipsUnitTests(): void
    {
        $log = $this->spyLog();
        LogOutgoingRequests::register();
        Http::fake(['*' => Http::response()]);

        Http::get('https://service.test');

        $log->shouldNotHaveReceived('info');
    }

    protected function spyLog(): MockInterface
    {
        $log = Log::spy();
        // The lowest Guzzle versions log PHP 8.4 deprecations through a channel
        $log->allows('channel')->andReturnSelf();

        return $log;
    }
}
