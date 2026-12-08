<?php

declare(strict_types=1);

namespace FrankfurterSDK\Params\Query\RootResource\ByDate;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'base' => 'base',
            'symbols' => 'symbols',
        ],
    ];

    protected const array SERIALIZATION = [
        'symbols' => 'csv',
    ];

    protected const array VALIDATION = [
        'symbols' => [
            'minItems' => 1,
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'AUD',
                        'BGN',
                        'BRL',
                        'CAD',
                        'CHF',
                        'CNY',
                        'CZK',
                        'DKK',
                        'EUR',
                        'GBP',
                        'HKD',
                        'HUF',
                        'IDR',
                        'ILS',
                        'INR',
                        'ISK',
                        'JPY',
                        'KRW',
                        'MXN',
                        'MYR',
                        'NOK',
                        'NZD',
                        'PHP',
                        'PLN',
                        'RON',
                        'SEK',
                        'SGD',
                        'THB',
                        'TRY',
                        'USD',
                        'ZAR',
                    ],
                ],
            ],
        ],
    ];

    public ?\FrankfurterSDK\Enums\Base $base;
    /** @var list<string>|null */
    public ?array $symbols;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $symbols
     */
    public function __construct(\FrankfurterSDK\Enums\Base|null|\SDKGenerator\Runtime\Omitted $base = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $symbols = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($base !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->base = $base;
        }
        if ($symbols !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->symbols = $symbols;
        }
        $this->validateLevel('request');
    }
}
