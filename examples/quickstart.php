<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \FrankfurterSDK\Api\LatestApi;
use \FrankfurterSDK\Enums\Base;
use \FrankfurterSDK\Query\Latest\Get as LatestQuery;
use \SDKRuntime\Connector;

$connector = new Connector(LatestApi::SERVERS[0]['url'], http_errors: true);

$query = new LatestQuery(['base' => Base::USD]);
$rates = LatestApi::get($query, connector: $connector);
echo $rates->date, ' ', $rates->rates['EUR'], "\n";
