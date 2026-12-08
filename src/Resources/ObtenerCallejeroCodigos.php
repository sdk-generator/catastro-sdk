<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ObtenerCallejeroCodigos extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ObtenerCallejeroCodigos',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ];

    /**
     * Streets of a municipality, by codes
     */
    public function get(?\CatastroSDK\Params\Query\ObtenerCallejeroCodigos\Get $query = null): mixed
    {
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
