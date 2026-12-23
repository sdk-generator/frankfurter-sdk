<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\DTO\{GetByDateResponse404, RatesOnDate};
use \FrankfurterSDK\Query\BaseSymbolsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RootApi extends FrankfurterSDK
{
    public static function getByDate(
        string $date,
        ?BaseSymbolsQuery $query = null,
        ?Connector $connector = null,
    ): RatesOnDate {
        /** @var RatesOnDate $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{date}',
            path: new UriParams(['date' => $date]),
            query: $query,
            auth: [],
            responses: [200 => RatesOnDate::class, 404 => GetByDateResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
