<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaDNPLOC extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_DNPLOC',
        'responseType' => 'mixed',
    ];

    /**
     * Non-protected data of a property by location
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaDNPLOC\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
