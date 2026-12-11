<?php

declare(strict_types=1);

namespace FrankfurterSDK;

final class StartDate extends \FrankfurterSDK\FrankfurterAPISDK
{
    /** GET /{start_date}.. [operationId: get.{start_date}..] */
    /**
     * Get rates for a time period
     *
     * Returns available historical rates from the start date through today. Dates without a published rate are omitted.
     */
    public static function get(string $start_date, ?\FrankfurterSDK\Params\Query\StartDate\Get $query = null): \FrankfurterSDK\Responses\StartDate\Get
    {
        return self::client()->resource(\FrankfurterSDK\Resources\StartDate::class)->get($start_date, $query);
    }
}
