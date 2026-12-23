<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\DTO\{GetStartDateEndDateResponse200, GetStartDateEndDateResponse404};
use \FrankfurterSDK\Path\EndDateStartDatePath;
use \FrankfurterSDK\Query\BaseSymbolsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StartDateEndDateApi extends FrankfurterSDK
{
    public static function get(
        EndDateStartDatePath $path,
        ?BaseSymbolsQuery $query = null,
        ?Connector $connector = null,
    ): GetStartDateEndDateResponse200 {
        /** @var GetStartDateEndDateResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{start_date}..{end_date}',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => GetStartDateEndDateResponse200::class, 404 => GetStartDateEndDateResponse404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
