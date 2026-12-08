<?php

declare(strict_types=1);

namespace CatastroSDK;

final class ObtenerCallejero extends \CatastroSDK\CatastroOVCCallejeroSDK
{
    /** GET /ObtenerCallejero [operationId: obtenerCallejero] */
    /**
     * Streets of a municipality
     */
    public static function get(?\CatastroSDK\Params\Query\ObtenerCallejero\Get $query = null): mixed
    {
        return self::client()->resource(\CatastroSDK\Resources\ObtenerCallejero::class)->get($query);
    }
}
