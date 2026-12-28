<?php
declare(strict_types=1);

namespace FrankfurterSDK\DTOs;

use \FrankfurterSDK\Collections\Rates;
use \FrankfurterSDK\Enums\Base;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RatesOnDate extends DTO
{
    public float $amount;

    #[Required]
    public Base $base;

    #[Required]
    public string $date;

    #[Required, Length(min: 1)]
    public Rates $rates;
}
