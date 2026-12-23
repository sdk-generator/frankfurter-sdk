<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\DTO\{GetLatestResponse404, RatesOnDate};
use \FrankfurterSDK\Query\BaseSymbolsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LatestApi extends FrankfurterSDK
{
    public static function get(
        ?BaseSymbolsQuery $query = null,
        ?Connector $connector = null,
    ): RatesOnDate {
        /** @var RatesOnDate $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/latest',
            query: $query,
            auth: [],
            responses: [200 => RatesOnDate::class, 404 => GetLatestResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
