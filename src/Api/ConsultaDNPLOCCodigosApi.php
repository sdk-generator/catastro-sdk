<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ConsultaDNPLOCCodigos\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaDNPLOCCodigosApi extends CatastroSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_DNPLOC_Codigos',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector, $server),
        );
    }
}
