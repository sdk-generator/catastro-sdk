<?php
declare(strict_types=1);

namespace CatastroSDK\Api;

use \UnexpectedValueException;
use \CatastroSDK\CatastroSDK;
use \CatastroSDK\DTOs\ProvinciasResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ObtenerProvinciasApi extends CatastroSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ProvinciasResponse {
        return self::call(
            method: Methods::GET,
            uri: '/ObtenerProvincias',
            auth: [],
            responses: [200 => ProvinciasResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
