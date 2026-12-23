<?php
declare(strict_types=1);

namespace FrankfurterSDK\Query;

use \FrankfurterSDK\Collections\BaseSymbolsQuerySymbols;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Request\QueryParams;

final class BaseSymbolsQuery extends QueryParams
{
    protected const array CSV = [
        'symbols',
    ];

    public Base $base;

    #[Items(min: 1)]
    public BaseSymbolsQuerySymbols $symbols;
}
