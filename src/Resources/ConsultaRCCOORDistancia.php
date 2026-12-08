<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaRCCOORDistancia extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_RCCOOR_Distancia',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCoordenadas.svc/json',
    ];

    /**
     * Cadastral references near some coordinates
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaRCCOORDistancia\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
