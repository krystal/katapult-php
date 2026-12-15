<p align="center"><img src="./katapult_logo.svg" alt="Katapult logo" width="40%" /></p>

---

[![Latest Version on Packagist](https://img.shields.io/packagist/v/krystal/katapult.svg?style=flat-square)](https://packagist.org/packages/krystal/katapult)
[![Total Downloads](https://img.shields.io/packagist/dt/krystal/katapult.svg?style=flat-square)](https://packagist.org/packages/krystal/katapult)

A PHP library for integrating with [Katapult](https://katapult.io/).

You can find all the Katapult Developer Docs [here](https://developers.katapult.io/).

## Version constraints
* [v1.x](https://github.com/krystal/katapult-php/tree/1.x) supports PHP 5.6
* [v2.x](https://github.com/krystal/katapult-php/tree/2.x) supports PHP 7.4

From version 3, we switched to an OpenAPI based generator.

Versions 3 and up follow semantic versioning. Versions 3 to 5 require PHP 8.1, and versions 6 and up require PHP 8.4.

Please refer to `composer.json` for any specific language requirements for your version.

## Installation

You can install the package via Composer:

```bash
composer require krystal/katapult
```

## Usage

The client sends requests with [Symfony HttpClient](https://symfony.com/doc/current/http_client.html). To configure it, for example to set a timeout or a proxy, pass your own `HttpClientInterface` to `setHttpClient` in `ClientFactory`.

When the API returns an error, the client throws an exception from `KatapultAPI\Core\Exception`. Each one implements `ApiException` and `WithResponseInterface`, so you can catch `ApiException` and call `getResponse()` for the HTTP response.

Most GET requests are lazy. A call such as `getZone()` returns straight away without sending anything. The request is sent when you first read a property of the result, and that read is where an `ApiException` is thrown, so put your `try`/`catch` around it.

The usage sample below emits the IPv4 and IPv6 addresses for each VM in your Organization.

```php
use KatapultAPI\Core\ClientFactory;

$katapult = (new ClientFactory('your-katapult-api-token'))->create();

$virtualMachines = $katapult->getOrganizationVirtualMachines([
    'organization[id]' => 'your-katapult-org-id',
])->virtualMachines;

foreach ($virtualMachines as $virtualMachine) {
    echo $virtualMachine->hostname . PHP_EOL;
    foreach ($virtualMachine->ipAddresses as $ipAddress) {
        $prefix = filter_var($ipAddress->address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? 'ipv4' : 'ipv6';
        echo '  ' . $prefix . ': ' . $ipAddress->address . PHP_EOL;
    }
}
```

Output

```
example
  ipv4: 93.184.216.34
  ipv6: 2606:2800:220:1:248:1893:25c8:1946
```
