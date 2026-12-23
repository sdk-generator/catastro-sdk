<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ObtenerCallejeroQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ObtenerCallejeroApi extends CatastroSDK
{
    public static function get(
        ObtenerCallejeroQuery $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/ObtenerCallejero',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector),
        );
    }
}
