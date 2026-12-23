<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ObtenerNumereroQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ObtenerNumereroApi extends CatastroSDK
{
    public static function get(
        ObtenerNumereroQuery $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/ObtenerNumerero',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector),
        );
    }
}
