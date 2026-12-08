<?php

declare(strict_types=1);

namespace CatastroSDK;

final class ObtenerCallejeroCodigos extends \CatastroSDK\CatastroOVCCallejeroSDK
{
    /** GET /ObtenerCallejeroCodigos [operationId: obtenerCallejeroCodigos] */
    /**
     * Streets of a municipality, by codes
     */
    public static function get(?\CatastroSDK\Params\Query\ObtenerCallejeroCodigos\Get $query = null): mixed
    {
        return self::client()->resource(\CatastroSDK\Resources\ObtenerCallejeroCodigos::class)->get($query);
    }
}
