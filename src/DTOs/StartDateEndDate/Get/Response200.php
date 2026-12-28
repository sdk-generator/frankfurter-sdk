<?php
declare(strict_types=1);

namespace FrankfurterSDK\DTOs\StartDateEndDate\Get;

use \FrankfurterSDK\Collections\RatesByDate;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public float $amount;

    #[Required]
    public Base $base;

    #[Required]
    public string $end_date;

    #[Required, Length(min: 1)]
    public RatesByDate $rates;

    #[Required]
    public string $start_date;
}
