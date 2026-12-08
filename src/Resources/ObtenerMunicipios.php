<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ObtenerMunicipios extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ObtenerMunicipios',
        'responseType' => '\\CatastroSDK\\DTOs\\MunicipiosResponse',
    ];

    public function get(?\CatastroSDK\Params\Query\ObtenerMunicipios\Get $query = null): \CatastroSDK\DTOs\MunicipiosResponse
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CatastroSDK\DTOs\MunicipiosResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
