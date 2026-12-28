# Catastro SDK for PHP: operations

[All 16 operations](#operation-index) are available under `CatastroSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`MunicipiosResponse`](../src/DTOs/MunicipiosResponse.php) in this SDK.

```php
use \CatastroSDK\DTOs\MunicipiosResponse;
```

## Operation example

The cadastral service can return an error in the same HTTP 200 envelope as a successful lookup. Inspect `lerr` before reading the municipality list.

```php
use \CatastroSDK\Api\ObtenerMunicipiosApi;
use \CatastroSDK\Query\ObtenerMunicipios\Get as ObtenerMunicipiosQuery;
use \SDKRuntime\Connector;

$connector = new Connector(ObtenerMunicipiosApi::SERVERS[0]['url'], http_errors: true);
$query = new ObtenerMunicipiosQuery(['Provincia' => 'A CORUÑA', 'Municipio' => 'ZAS']);
$result = ObtenerMunicipiosApi::get($query, $connector)->consulta_municipieroResult;

if (isset($result->lerr)) {
    echo $result->lerr->err[0]->des;
} else {
    echo $result->municipiero->muni[0]->nm;
}
```

See the [generated API classes](../src/Api) and [offline tests](../Tests/MunicipalitiesTest.php).

## Operation index

| Operation | HTTP | Path | Method under `CatastroSDK\Api` |
| --- | --- | --- | --- |
| Coordinates of a cadastral reference | GET | `/Consulta_CPMRC` | [`ConsultaCPMRCApi::get()`](../src/Api/ConsultaCPMRCApi.php#L13) |
| Non-protected data of a property by location | GET | `/Consulta_DNPLOC` | [`ConsultaDNPLOCApi::get()`](../src/Api/ConsultaDNPLOCApi.php#L13) |
| Non-protected data of a property by location, by codes | GET | `/Consulta_DNPLOC_Codigos` | [`ConsultaDNPLOCCodigosApi::get()`](../src/Api/ConsultaDNPLOCCodigosApi.php#L13) |
| Non-protected data of a property by polygon and parcel | GET | `/Consulta_DNPPP` | [`ConsultaDNPPPApi::get()`](../src/Api/ConsultaDNPPPApi.php#L13) |
| Non-protected data of a property by polygon and parcel, by codes | GET | `/Consulta_DNPPP_Codigos` | [`ConsultaDNPPPCodigosApi::get()`](../src/Api/ConsultaDNPPPCodigosApi.php#L13) |
| consultaDnprc | GET | `/Consulta_DNPRC` | [`ConsultaDNPRCApi::get()`](../src/Api/ConsultaDNPRCApi.php#L15) |
| Non-protected data of a property by cadastral reference, by codes | GET | `/Consulta_DNPRC_Codigos` | [`ConsultaDNPRCCodigosApi::get()`](../src/Api/ConsultaDNPRCCodigosApi.php#L13) |
| Cadastral reference at some coordinates | GET | `/Consulta_RCCOOR` | [`ConsultaRCCOORApi::get()`](../src/Api/ConsultaRCCOORApi.php#L13) |
| Cadastral references near some coordinates | GET | `/Consulta_RCCOOR_Distancia` | [`ConsultaRCCOORDistanciaApi::get()`](../src/Api/ConsultaRCCOORDistanciaApi.php#L13) |
| Streets of a municipality | GET | `/ObtenerCallejero` | [`ObtenerCallejeroApi::get()`](../src/Api/ObtenerCallejeroApi.php#L13) |
| Streets of a municipality, by codes | GET | `/ObtenerCallejeroCodigos` | [`ObtenerCallejeroCodigosApi::get()`](../src/Api/ObtenerCallejeroCodigosApi.php#L13) |
| obtenerMunicipios | GET | `/ObtenerMunicipios` | [`ObtenerMunicipiosApi::get()`](../src/Api/ObtenerMunicipiosApi.php#L15) |
| Municipalities of a province, by codes | GET | `/ObtenerMunicipiosCodigos` | [`ObtenerMunicipiosCodigosApi::get()`](../src/Api/ObtenerMunicipiosCodigosApi.php#L13) |
| Street numbers of a street | GET | `/ObtenerNumerero` | [`ObtenerNumereroApi::get()`](../src/Api/ObtenerNumereroApi.php#L13) |
| Street numbers of a street, by codes | GET | `/ObtenerNumereroCodigos` | [`ObtenerNumereroCodigosApi::get()`](../src/Api/ObtenerNumereroCodigosApi.php#L13) |
| obtenerProvincias | GET | `/ObtenerProvincias` | [`ObtenerProvinciasApi::get()`](../src/Api/ObtenerProvinciasApi.php#L14) |
