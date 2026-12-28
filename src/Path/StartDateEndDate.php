<?php
declare(strict_types=1);

namespace FrankfurterSDK\Path;

use \SDKRuntime\Request\UriParams;

final class StartDateEndDate extends UriParams
{
    public string $end_date;

    public string $start_date;
}
