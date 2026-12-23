<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\CoorXCoorYSRSQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaRCCOORDistanciaApi extends CatastroSDK
{
    public static function get(
        CoorXCoorYSRSQuery $query,
        ?Connector $connector = null,
        string|int|null $server = 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCoordenadas.svc/json',
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_RCCOOR_Distancia',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector, $server),
        );
    }
}
