<?php declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Spawnia\Sailor\Client\Guzzle;

final class GuzzleSender
{
    public function __construct(
        public ClientInterface $client
    ) {}
}

new Client();

new Guzzle('https://example.com');
