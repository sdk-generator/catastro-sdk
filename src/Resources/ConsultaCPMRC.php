<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaCPMRC extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_CPMRC',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCoordenadas.svc/json',
    ];

    /**
     * Coordinates of a cadastral reference
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaCPMRC\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
