<?php

declare(strict_types=1);

namespace CatastroSDK\Resources;

final class ConsultaDNPRC extends \CatastroSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/Consulta_DNPRC',
        'responseType' => '\\CatastroSDK\\DTOs\\DnprcResponse',
    ];

    public function get(?\CatastroSDK\Params\Query\ConsultaDNPRC\Get $query = null): \CatastroSDK\DTOs\DnprcResponse
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CatastroSDK\DTOs\DnprcResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
