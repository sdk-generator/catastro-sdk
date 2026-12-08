<?php

declare(strict_types=1);

namespace CatastroSDK;

final class ConsultaRCCOOR extends \CatastroSDK\CatastroOVCCallejeroSDK
{
    /** GET /Consulta_RCCOOR [operationId: consultaRccoor] */
    /**
     * Cadastral reference at some coordinates
     */
    public static function get(?\CatastroSDK\Params\Query\ConsultaRCCOOR\Get $query = null): mixed
    {
        return self::client()->resource(\CatastroSDK\Resources\ConsultaRCCOOR::class)->get($query);
    }
}
