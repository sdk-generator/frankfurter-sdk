<?php

declare(strict_types=1);

namespace FrankfurterSDK\PathParams;

final class StartDateEndDate extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'end_date',
        'start_date',
    ];

    public string $end_date;
    public string $start_date;

    public function __construct(string $end_date, string $start_date)
    {
        $this->end_date = $end_date;
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
