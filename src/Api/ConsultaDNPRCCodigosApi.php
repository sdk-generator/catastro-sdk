<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ConsultaDnprcCodigosQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaDNPRCCodigosApi extends CatastroSDK
{
    public static function get(
        ?ConsultaDnprcCodigosQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_DNPRC_Codigos',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector, $server),
        );
    }
}
