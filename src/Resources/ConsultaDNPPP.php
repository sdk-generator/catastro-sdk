<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaDNPPP extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_DNPPP',
        'responseType' => 'mixed',
    ];

    /**
     * Non-protected data of a property by polygon and parcel
     */
    public function get(?\CatastroSDK\Params\Query\ConsultaDNPPP\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
