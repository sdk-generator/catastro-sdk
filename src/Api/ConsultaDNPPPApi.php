<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ConsultaDnpppQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaDNPPPApi extends CatastroSDK
{
    public static function get(
        ConsultaDnpppQuery $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_DNPPP',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector),
        );
    }
}
