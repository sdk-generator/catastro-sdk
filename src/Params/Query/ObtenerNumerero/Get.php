<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ObtenerNumerero;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Municipio',
        'NomVia',
        'Provincia',
        'TipoVia',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Municipio' => 'Municipio',
            'NomVia' => 'NomVia',
            'Numero' => 'Numero',
            'Provincia' => 'Provincia',
            'TipoVia' => 'TipoVia',
        ],
    ];

    public string $Municipio;
    public string $NomVia;
    public ?string $Numero;
    public string $Provincia;
    public string $TipoVia;

    public function __construct(string $Municipio, string $NomVia, string $Provincia, string $TipoVia, string|null|\SDKGenerator\Runtime\Omitted $Numero = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->Municipio = $Municipio;
        $this->NomVia = $NomVia;
        if ($Numero !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Numero = $Numero;
        }
        $this->Provincia = $Provincia;
        $this->TipoVia = $TipoVia;
        $this->validateLevel('request');
    }
}
