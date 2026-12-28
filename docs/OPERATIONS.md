# Frankfurter SDK for PHP: operations

[All 5 operations](#operation-index) are available under `FrankfurterSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`RatesOnDate`](../src/DTOs/RatesOnDate.php) in this SDK.

```php
use \FrankfurterSDK\DTOs\RatesOnDate;
```

## Operation index

| Operation | HTTP | Path | Method under `FrankfurterSDK\Api` |
| --- | --- | --- | --- |
| Get available currencies | GET | `/currencies` | [`CurrenciesApi::get()`](../src/Api/CurrenciesApi.php#L14) |
| Get the latest rates | GET | `/latest` | [`LatestApi::get()`](../src/Api/LatestApi.php#L16) |
| Get rates for a past date | GET | `/{date}` | [`RootApi::getByDate()`](../src/Api/RootApi.php#L17) |
| Get rates for a time period | GET | `/{start_date}..` | [`StartDateApi::get()`](../src/Api/StartDateApi.php#L16) |
| Get rates for a time period | GET | `/{start_date}..{end_date}` | [`StartDateEndDateApi::get()`](../src/Api/StartDateEndDateApi.php#L16) |
