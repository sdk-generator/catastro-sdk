<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ObtenerCallejero extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ObtenerCallejero',
        'responseType' => 'mixed',
    ];

    /**
     * Streets of a municipality
     */
    public function get(?\CatastroSDK\Params\Query\ObtenerCallejero\Get $query = null): mixed
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var mixed $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
