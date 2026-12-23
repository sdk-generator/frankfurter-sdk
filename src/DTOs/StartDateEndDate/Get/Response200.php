<?php
declare(strict_types=1);

namespace FrankfurterSDK\DTOs\StartDateEndDate\Get;

use \FrankfurterSDK\Collections\RatesByDate;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"amount":{"exclusiveMinimum":0}}}')]
final class Response200 extends DTO
{
    public float $amount;

    #[Required]
    public Base $base;

    #[Required]
    public string $end_date;

    #[Required]
    public RatesByDate $rates;

    #[Required]
    public string $start_date;
}
