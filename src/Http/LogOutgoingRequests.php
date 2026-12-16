<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Http;

use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\TransferStats;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\RequestInterface;

/**
 * Logs each HTTP client attempt without query, credentials, bodies or error messages, which may carry secrets.
 */
class LogOutgoingRequests
{
    public const MESSAGE = 'Outgoing HTTP request';

    /** Skipped in unit tests, where fakes have no transfer time and strict log mocks would trip over the line. */
    public static function register(): void
    {
        if (App::runningUnitTests()) {
            return;
        }

        Http::globalMiddleware(new self());
    }

    /** @param callable(RequestInterface, array<mixed>): PromiseInterface $handler */
    public function __invoke(callable $handler): callable
    {
        return function (RequestInterface $request, array $options) use ($handler): PromiseInterface {
            $previousOnStats = $options[RequestOptions::ON_STATS] ?? null;

            $options[RequestOptions::ON_STATS] = function (TransferStats $transferStats) use ($previousOnStats, $options): void {
                $this->log($transferStats, $options);

                if (is_callable($previousOnStats)) {
                    $previousOnStats($transferStats);
                }
            };

            return $handler($request, $options);
        };
    }

    /** @param array<mixed> $options */
    protected function log(TransferStats $transferStats, array $options): void
    {
        $uri = $transferStats->getEffectiveUri();
        $port = $uri->getPort();
        $handlerStats = $transferStats->getHandlerStats();
        $curlError = $transferStats->getHandlerErrorData();

        Log::info(self::MESSAGE, [
            'method' => $transferStats->getRequest()->getMethod(),
            'host' => $port === null
                ? $uri->getHost()
                : "{$uri->getHost()}:{$port}",
            'path' => $uri->getPath(),
            'status' => $transferStats->getResponse()?->getStatusCode(),
            'seconds' => $transferStats->getTransferTime(),
            'connect_seconds' => $handlerStats['connect_time'] ?? null,
            'timeout' => $options[RequestOptions::TIMEOUT] ?? null,
            'connect_timeout' => $options[RequestOptions::CONNECT_TIMEOUT] ?? null,
            'curl_error' => is_int($curlError) && $curlError !== 0
                ? $curlError
                : null,
        ]);
    }
}
