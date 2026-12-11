<?php

declare(strict_types=1);

namespace IdealPostcodes;

use Http\Discovery\Exception as DiscoveryException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use IdealPostcodes\Exceptions\MissingApiKey;
use IdealPostcodes\Exceptions\MissingHttpClient;
use IdealPostcodes\Transporters\HttpTransporter;
use IdealPostcodes\ValueObjects\BaseUri;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

final class Factory
{
    public const DEFAULT_BASE_URI = 'https://api.ideal-postcodes.co.uk/v1';

    private ?string $apiKey = null;

    private ?string $managementKey = null;

    private ?ClientInterface $httpClient = null;

    private ?RequestFactoryInterface $requestFactory = null;

    private ?StreamFactoryInterface $streamFactory = null;

    private ?string $baseUri = null;

    /**
     * @var array<string, string>
     */
    private array $headers = [];

    /**
     * The API key (`ak_…`) or licensee key (`sl_…`) sent with address operations.
     */
    public function withApiKey(string $apiKey): self
    {
        $this->apiKey = trim($apiKey);

        return $this;
    }

    /**
     * The Management Key (`uk_…`) sent with key, licensee and config operations.
     * Keep it on your server. `null`, `false` and `''` mean no key, so an unset
     * `getenv()` passes straight through.
     */
    public function withManagementKey(string|false|null $managementKey): self
    {
        $managementKey = is_string($managementKey) ? trim($managementKey) : '';
        $this->managementKey = $managementKey === '' ? null : $managementKey;

        return $this;
    }

    /**
     * The PSR-18 client to send requests with. Found by discovery when not set.
     * Configure timeouts, proxies and retries on this client.
     */
    public function withHttpClient(ClientInterface $client): self
    {
        $this->httpClient = $client;

        return $this;
    }

    /**
     * The PSR-17 request factory. Found by discovery when not set.
     */
    public function withRequestFactory(RequestFactoryInterface $factory): self
    {
        $this->requestFactory = $factory;

        return $this;
    }

    /**
     * The PSR-17 stream factory for JSON request bodies. Found by discovery when not set.
     */
    public function withStreamFactory(StreamFactoryInterface $factory): self
    {
        $this->streamFactory = $factory;

        return $this;
    }

    /**
     * The API base URI. Defaults to `https://api.ideal-postcodes.co.uk/v1`.
     */
    public function withBaseUri(string $baseUri): self
    {
        $this->baseUri = $baseUri;

        return $this;
    }

    /**
     * A header sent with every request. Header names are case-insensitive, so
     * setting one again replaces it. A `User-Agent` naming your application is
     * sent ahead of the SDK's own identifier, never in place of it.
     */
    public function withHttpHeader(string $name, string $value): self
    {
        foreach (array_keys($this->headers) as $existing) {
            if (strcasecmp($existing, $name) === 0) {
                unset($this->headers[$existing]);
            }
        }

        $this->headers[$name] = $value;

        return $this;
    }

    public function make(): Client
    {
        $apiKey = $this->apiKey;

        if ($apiKey === null || $apiKey === '') {
            throw new MissingApiKey();
        }

        try {
            $httpClient = $this->httpClient ?? Psr18ClientDiscovery::find();
            $requestFactory = $this->requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
            $streamFactory = $this->streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();
        } catch (DiscoveryException $exception) {
            throw new MissingHttpClient($exception);
        }

        $transporter = new HttpTransporter(
            client: $httpClient,
            requestFactory: $requestFactory,
            streamFactory: $streamFactory,
            baseUri: BaseUri::from($this->baseUri ?? self::DEFAULT_BASE_URI),
            credentials: new Credentials($apiKey, $this->managementKey),
            headers: $this->headersWithUserAgent(),
        );

        return new Client($transporter);
    }

    /**
     * The configured headers with the SDK identifier appended to any
     * `User-Agent` the caller set, so the API can always tell which SDK
     * version and PHP version sent a request.
     *
     * @return array<string, string>
     */
    private function headersWithUserAgent(): array
    {
        $headers = [];
        $userAgent = '';

        foreach ($this->headers as $name => $value) {
            if (strcasecmp($name, 'User-Agent') === 0) {
                $userAgent = trim($value);

                continue;
            }

            $headers[$name] = $value;
        }

        $identifier = IdealPostcodes::userAgent();
        $headers['User-Agent'] = $userAgent === '' ? $identifier : $userAgent.' '.$identifier;

        return $headers;
    }
}
