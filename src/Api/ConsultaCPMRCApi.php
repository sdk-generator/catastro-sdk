<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ConsultaCpmrcQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaCPMRCApi extends CatastroSDK
{
    public static function get(
        ConsultaCpmrcQuery $query,
        ?Connector $connector = null,
        string|int|null $server = 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCoordenadas.svc/json',
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_CPMRC',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector, $server),
        );
    }
}
