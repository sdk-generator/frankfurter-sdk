<?php
declare(strict_types=1);

namespace FrankfurterSDK\Query\StartDateEndDate;

use \FrankfurterSDK\Collections\StartDateEndDate\Get\Query\Symbols;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    protected const array CSV = [
        'symbols',
    ];

    public Base $base;

    #[Length(min: 1)]
    public Symbols $symbols;
}
