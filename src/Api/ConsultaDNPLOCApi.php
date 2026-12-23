<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \CatastroSDK\CatastroSDK;
use \CatastroSDK\Query\ConsultaDnplocQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaDNPLOCApi extends CatastroSDK
{
    public static function get(
        ConsultaDnplocQuery $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_DNPLOC',
            query: $query,
            auth: [],
            responses: [200 => 'mixed'],
            connector: self::connection($connector),
        );
    }
}
