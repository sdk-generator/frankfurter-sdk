<?php
declare(strict_types=1);

namespace FrankfurterSDK\Api;

use \UnexpectedValueException;
use \FrankfurterSDK\FrankfurterSDK;
use \FrankfurterSDK\DTOs\StartDateEndDate\Get\{Response200, Response404};
use \FrankfurterSDK\Path\StartDateEndDate;
use \FrankfurterSDK\Query\StartDateEndDate\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StartDateEndDateApi extends FrankfurterSDK
{
    public static function get(
        StartDateEndDate $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{start_date}..{end_date}',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => Response200::class, 404 => Response404::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
