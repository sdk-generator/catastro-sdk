<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaDNPRCCodigos extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_DNPRC_Codigos',
        'responseType' => 'mixed',
        'serverUrl' => 'https://ovc.catastro.meh.es/OVCServWeb/OVCWcfCallejero/COVCCallejeroCodigos.svc/json',
    ];

    /**
     * Non-protected data of a property by cadastral reference, by codes
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaDNPRCCodigos\Get $query = null): mixed
    {
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
