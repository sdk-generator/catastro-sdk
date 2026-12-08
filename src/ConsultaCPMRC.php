<?php

declare(strict_types=1);

namespace CatastroSDK;

final class ConsultaCPMRC extends \CatastroSDK\CatastroOVCCallejeroSDK
{
    /** GET /Consulta_CPMRC [operationId: consultaCpmrc] */
    /**
     * Coordinates of a cadastral reference
     */
    public static function get(?\CatastroSDK\Params\Query\ConsultaCPMRC\Get $query = null): mixed
    {
        return self::client()->resource(\CatastroSDK\Resources\ConsultaCPMRC::class)->get($query);
    }
}
