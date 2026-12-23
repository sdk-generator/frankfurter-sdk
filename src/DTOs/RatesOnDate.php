<?php
declare(strict_types=1);

namespace FrankfurterSDK\DTOs;

use \FrankfurterSDK\Collections\Rates;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"amount":{"exclusiveMinimum":0}}}')]
final class RatesOnDate extends DTO
{
    public float $amount;

    #[Required]
    public Base $base;

    #[Required]
    public string $date;

    #[Required]
    public Rates $rates;
}
