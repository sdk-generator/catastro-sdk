<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaRCCOOR extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_RCCOOR',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCoordenadas.svc/json',
    ];

    /**
     * Cadastral reference at some coordinates
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaRCCOOR\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
