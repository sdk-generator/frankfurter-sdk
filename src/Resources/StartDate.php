<?php

declare(strict_types=1);

namespace FrankfurterSDK\Resources;

final class StartDate extends \FrankfurterSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{start_date}..',
        'errors' => [
            404 => '\\FrankfurterSDK\\Responses\\Errors\\Status404Response',
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\FrankfurterSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\FrankfurterSDK\\Responses\\StartDate\\Get',
    ];

    /**
     * Get rates for a time period
     *
     * Returns available historical rates from the start date through today. Dates without a published rate are omitted.
     */
    public function get(string $start_date, ?\FrankfurterSDK\Params\Query\StartDate\Get $query = null): \FrankfurterSDK\Responses\StartDate\Get
    {
        /** @var \FrankfurterSDK\Responses\StartDate\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['start_date' => $start_date], query: $query);
        return $result;
    }
}
