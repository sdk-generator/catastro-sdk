<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ObtenerNumereroCodigosQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ObtenerNumereroCodigosApi extends CatastroSDK
{
    public static function get(
        ?ObtenerNumereroCodigosQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/ObtenerNumereroCodigos',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector, $server),
        );
    }
}
