<?php

declare(strict_types=1);

namespace KatapultAPI\Core;

use Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ClientFactory
{
    /**
     * @var string Your API key from Katapult.
     */
    private string $token;

    /**
     * @var string The host to use. Defaults to Katapult production.
     *             You probably don't need to change this unless you work at Krystal!
     */
    private string $host = 'api.katapult.io';

    private string $version;

    /**
     * @var HttpClientInterface|null Optional HTTP client to use. Defaults to Symfony's HttpClient::create().
     */
    private ?HttpClientInterface $httpClient = null;

    public function __construct(string $token)
    {
        $this->token = $token;
        $this->version = trim(file_get_contents(__DIR__ . '/../../VERSION'));
    }

    /**
     * @param string $host Hostname for Katapult. You don't need to explicitly set this if you're using api.katapult.io.
     *
     * @return $this
     */
    public function setHost(string $host): self
    {
        $this->host = $host;

        return $this;
    }

    /**
     * @param HttpClientInterface|null $httpClient Inject a configured Symfony HTTP client, for example to set timeouts or a proxy.
     *
     * @return $this
     */
    public function setHttpClient(?HttpClientInterface $httpClient): self
    {
        $this->httpClient = $httpClient;

        return $this;
    }

    /**
     * Create an instance of the Katapult API Client.
     * @return Client
     */
    public function create(): Client
    {
        $headers = [
            'Authorization' => 'Bearer ' . $this->token,
            'User-Agent' => 'KatapultAPIClientPHP/' . $this->version,
        ];

        return Client::create(
            $this->httpClient,
            [
                new ServerUrlHttpClient('https://' . $this->host . '/core/v1'),
                fn (HttpClientInterface $client): HttpClientInterface => $client->withOptions(['headers' => $headers]),
            ],
            applyServerPlugins: false,
        );
    }
}
