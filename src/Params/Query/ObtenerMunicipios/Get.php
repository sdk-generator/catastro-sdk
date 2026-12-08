<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ObtenerMunicipios;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Provincia',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Municipio' => 'Municipio',
            'Provincia' => 'Provincia',
        ],
    ];

    public ?string $Municipio;
    public string $Provincia;

    public function __construct(string $Provincia, string|null|\SDKGenerator\Runtime\Omitted $Municipio = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Municipio !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Municipio = $Municipio;
        }
        $this->Provincia = $Provincia;
        $this->validateLevel('request');
    }
}
