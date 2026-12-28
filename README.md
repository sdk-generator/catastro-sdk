# Catastro SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/catastro-sdk.svg)](https://packagist.org/packages/sdk-generator/catastro-sdk)

**Spanish cadastre street index, property data and coordinates from PHP, with no credentials.**

The free public services of the Sede Electrónica del Catastro (provinces, municipalities, streets, numbers, non-protected property data and coordinate conversion) behind typed PHP calls. No account, no key.

> Unofficial. Not affiliated with, endorsed by or supported by the Spanish Cadastre (Dirección General del Catastro). See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/catastro-sdk:^0.5.0"
```

## Quick start

Look up a municipality by province and name. The service can return an error envelope with HTTP 200.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \CatastroSDK\Api\ObtenerMunicipiosApi;
use \CatastroSDK\Query\ObtenerMunicipios\Get as MunicipalityQuery;
use \SDKRuntime\Connector;

$connector = new Connector(ObtenerMunicipiosApi::SERVERS[0]['url'], http_errors: true);

$query = new MunicipalityQuery(['Provincia' => 'A CORUÑA', 'Municipio' => 'ZAS']);
$result = ObtenerMunicipiosApi::get($query, connector: $connector)->consulta_municipieroResult;
foreach ($result->municipiero->muni ?? [] as $town) {
    echo $town->nm, "\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 16 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/catastro-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `CatastroSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\CatastroSDK\CatastroSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

The [municipality example](docs/OPERATIONS.md#operation-example) shows how to distinguish a match from an application error.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

16 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `Consulta_CPMRC` | 1 |
| `Consulta_DNPLOC` | 1 |
| `Consulta_DNPLOC_Codigos` | 1 |
| `Consulta_DNPPP` | 1 |
| `Consulta_DNPPP_Codigos` | 1 |
| `Consulta_DNPRC` | 1 |
| `Consulta_DNPRC_Codigos` | 1 |
| `Consulta_RCCOOR` | 1 |
| `Consulta_RCCOOR_Distancia` | 1 |
| `ObtenerCallejero` | 1 |
| `ObtenerCallejeroCodigos` | 1 |
| `ObtenerMunicipios` | 1 |

…and 4 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- The service does not publish an OpenAPI file: the contract was written from its help pages and manual, and only three answers are typed (see NOTICE.md).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.catastro.hacienda.gob.es/ayuda/servicios_web.htm)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
