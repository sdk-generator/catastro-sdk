# Catastro SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`MunicipiosResponse`](../src/DTOs/MunicipiosResponse.php) in this SDK.

```php
use \CatastroSDK\DTOs\MunicipiosResponse;
```

## Runtime 4 preview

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

## Runtime 3 operations for 0.4.0

16 operations. Each is a static method of a facade class (`CatastroSDK\...`); configure the SDK once with `CatastroOVCCallejeroSDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(ResourceClass::class)`.

`ObtenerMunicipios` can return a domain error with HTTP `200`. Read `$result->consulta_municipieroResult->lerr->err` when `lerr` is present. Use `isset()` to check for that field before accessing it.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| Coordinates of a cadastral reference | GET | `/Consulta_CPMRC` | `ConsultaCPMRC::get()` |
| Non-protected data of a property by location | GET | `/Consulta_DNPLOC` | `ConsultaDNPLOC::get()` |
| Non-protected data of a property by location, by codes | GET | `/Consulta_DNPLOC_Codigos` | `ConsultaDNPLOCCodigos::get()` |
| Non-protected data of a property by polygon and parcel | GET | `/Consulta_DNPPP` | `ConsultaDNPPP::get()` |
| Non-protected data of a property by polygon and parcel, by codes | GET | `/Consulta_DNPPP_Codigos` | `ConsultaDNPPPCodigos::get()` |
| consultaDnprc | GET | `/Consulta_DNPRC` | `ConsultaDNPRC::get()` |
| Non-protected data of a property by cadastral reference, by codes | GET | `/Consulta_DNPRC_Codigos` | `ConsultaDNPRCCodigos::get()` |
| Cadastral reference at some coordinates | GET | `/Consulta_RCCOOR` | `ConsultaRCCOOR::get()` |
| Cadastral references near some coordinates | GET | `/Consulta_RCCOOR_Distancia` | `ConsultaRCCOORDistancia::get()` |
| Streets of a municipality | GET | `/ObtenerCallejero` | `ObtenerCallejero::get()` |
| Streets of a municipality, by codes | GET | `/ObtenerCallejeroCodigos` | `ObtenerCallejeroCodigos::get()` |
| obtenerMunicipios | GET | `/ObtenerMunicipios` | `ObtenerMunicipios::get()` |
| Municipalities of a province, by codes | GET | `/ObtenerMunicipiosCodigos` | `ObtenerMunicipiosCodigos::get()` |
| Street numbers of a street | GET | `/ObtenerNumerero` | `ObtenerNumerero::get()` |
| Street numbers of a street, by codes | GET | `/ObtenerNumereroCodigos` | `ObtenerNumereroCodigos::get()` |
| obtenerProvincias | GET | `/ObtenerProvincias` | `ObtenerProvincias::get()` |
