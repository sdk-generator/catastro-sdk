<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \CatastroSDK\Api\ObtenerMunicipiosApi;
use \CatastroSDK\Query\ObtenerMunicipios\Get as MunicipalityQuery;
use \SDKRuntime\Connector;

$connector = new Connector(ObtenerMunicipiosApi::SERVERS[0]['url'], http_errors: true);

$query = new MunicipalityQuery(['Provincia' => 'A CORUÑA', 'Municipio' => 'ZAS']);
$result = ObtenerMunicipiosApi::get($query, connector: $connector)->consulta_municipieroResult;
foreach ($result->municipiero->muni ?? [] as $town) {
    echo $town->nm, "\n";
}
