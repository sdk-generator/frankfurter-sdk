<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use FrankfurterSDK\Configuration;
use FrankfurterSDK\Enums\BaseEnum;
use FrankfurterSDK\FrankfurterAPISDK;
use FrankfurterSDK\Params\Query\Latest\Get as LatestParams;
use FrankfurterSDK\Latest;

$configuration = new Configuration();
FrankfurterAPISDK::configure($configuration);

$params = new LatestParams(base: BaseEnum::USD, symbols: ['EUR', 'GBP']);

$latest = Latest::get($params);

echo json_encode($latest), "\n";
