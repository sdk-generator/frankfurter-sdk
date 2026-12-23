<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\Collections\Currencies;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CurrenciesApi extends FrankfurterSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Currencies {
        return self::call(
            method: Methods::GET,
            uri: '/currencies',
            auth: [],
            responses: [200 => Currencies::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
