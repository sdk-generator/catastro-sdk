<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \UnexpectedValueException;
use \CatastroSDK\CatastroSDK;
use \CatastroSDK\DTOs\DnprcResponse;
use \CatastroSDK\Query\ConsultaDnprcQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConsultaDNPRCApi extends CatastroSDK
{
    public static function get(
        ConsultaDnprcQuery $query,
        ?Connector $connector = null,
    ): DnprcResponse {
        return self::call(
            method: Methods::GET,
            uri: '/Consulta_DNPRC',
            query: $query,
            auth: [],
            responses: [200 => DnprcResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
