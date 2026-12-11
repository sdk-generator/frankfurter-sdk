<?php

declare(strict_types=1);

namespace FrankfurterSDK;

final class StartDateEndDate extends \FrankfurterSDK\FrankfurterAPISDK
{
    /** GET /{start_date}..{end_date} [operationId: get.{start_date}..{end_date}] */
    /**
     * Get rates for a time period
     *
     * Returns available historical rates in the requested date range. Dates without a published rate are omitted.
     */
    public static function get(\FrankfurterSDK\PathParams\StartDateEndDate $identifier, ?\FrankfurterSDK\Params\Query\StartDateEndDate\Get $query = null): \FrankfurterSDK\Responses\StartDateEndDate\Get
    {
        return self::client()->resource(\FrankfurterSDK\Resources\StartDateEndDate::class)->get($identifier, $query);
    }
}
