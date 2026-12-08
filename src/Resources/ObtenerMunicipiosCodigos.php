<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ObtenerMunicipiosCodigos extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ObtenerMunicipiosCodigos',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ];

    /**
     * Municipalities of a province, by codes
     */
    public function get(?\CatastroSDK\Params\Query\ObtenerMunicipiosCodigos\Get $query = null): mixed
    {
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
