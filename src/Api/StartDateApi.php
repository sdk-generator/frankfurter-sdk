<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\DTO\{GetStartDateResponse200, GetStartDateResponse404};
use \FrankfurterSDK\Query\BaseSymbolsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StartDateApi extends FrankfurterSDK
{
    public static function get(
        string $start_date,
        ?BaseSymbolsQuery $query = null,
        ?Connector $connector = null,
    ): GetStartDateResponse200 {
        /** @var GetStartDateResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{start_date}..',
            path: new UriParams(['start_date' => $start_date]),
            query: $query,
            auth: [],
            responses: [200 => GetStartDateResponse200::class, 404 => GetStartDateResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
