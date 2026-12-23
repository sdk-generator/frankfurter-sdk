<?php
declare(strict_types=1);

namespace FrankfurterSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class EndDateStartDatePath extends UriParams
{
    #[Required]
    public string $end_date;

    #[Required]
    public string $start_date;
}
