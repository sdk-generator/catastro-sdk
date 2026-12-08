<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ObtenerNumerero extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ObtenerNumerero',
        'responseType' => 'mixed',
    ];

    /**
     * Street numbers of a street
     */
    public function get(?\CatastroSDK\Params\Query\ObtenerNumerero\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
