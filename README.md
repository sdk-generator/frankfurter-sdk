# Frankfurter SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/frankfurter-sdk.svg)](https://packagist.org/packages/sdk-generator/frankfurter-sdk)

**Current and historical exchange rates as typed PHP, no API key.**

Latest rates, rates on a date, rate series over a period and the list of currencies from the Frankfurter API (European Central Bank and other public providers), with typed answers and no key to manage.

> Unofficial. Not affiliated with, endorsed by or supported by the Frankfurter project. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/frankfurter-sdk:^0.5.0"
```

## Quick start

Request the latest rates in US dollars. The base is an enum and the rates are keyed by currency code.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \FrankfurterSDK\Api\LatestApi;
use \FrankfurterSDK\Enums\Base;
use \FrankfurterSDK\Query\Latest\Get as LatestQuery;
use \SDKRuntime\Connector;

$connector = new Connector(LatestApi::SERVERS[0]['url'], http_errors: true);

$query = new LatestQuery(['base' => Base::USD]);
$rates = LatestApi::get($query, connector: $connector);
echo $rates->date, ' ', $rates->rates['EUR'], "\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 5 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/frankfurter-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `FrankfurterSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\FrankfurterSDK\FrankfurterSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

5 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `/` | 3 |
| `currencies` | 1 |
| `latest` | 1 |

## Good to know

- Rates are informational and come from public providers such as the European Central Bank; this is not financial advice.
- The service has rate limits: cache what you can.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://frankfurter.dev/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
