<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \UnexpectedValueException;
use \CatastroSDK\CatastroSDK;
use \CatastroSDK\DTOs\MunicipiosResponse;
use \CatastroSDK\Query\ObtenerMunicipiosQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ObtenerMunicipiosApi extends CatastroSDK
{
    public static function get(
        ObtenerMunicipiosQuery $query,
        ?Connector $connector = null,
    ): MunicipiosResponse {
        return self::call(
            method: Methods::GET,
            uri: '/ObtenerMunicipios',
            query: $query,
            auth: [],
            responses: [200 => MunicipiosResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
