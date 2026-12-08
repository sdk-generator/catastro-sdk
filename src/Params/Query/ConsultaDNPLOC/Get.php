<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPLOC;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Calle',
        'Municipio',
        'Provincia',
        'Sigla',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Bloque' => 'Bloque',
            'Calle' => 'Calle',
            'Escalera' => 'Escalera',
            'Municipio' => 'Municipio',
            'Numero' => 'Numero',
            'Planta' => 'Planta',
            'Provincia' => 'Provincia',
            'Puerta' => 'Puerta',
            'Sigla' => 'Sigla',
        ],
    ];

    public ?string $Bloque;
    public string $Calle;
    public ?string $Escalera;
    public string $Municipio;
    public ?string $Numero;
    public ?string $Planta;
    public string $Provincia;
    public ?string $Puerta;
    public string $Sigla;

    public function __construct(string $Calle, string $Municipio, string $Provincia, string $Sigla, string|null|\SDKGenerator\Runtime\Omitted $Bloque = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Escalera = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Numero = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Planta = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Puerta = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Bloque !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Bloque = $Bloque;
        }
        $this->Calle = $Calle;
        if ($Escalera !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Escalera = $Escalera;
        }
        $this->Municipio = $Municipio;
        if ($Numero !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Numero = $Numero;
        }
        if ($Planta !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Planta = $Planta;
        }
        $this->Provincia = $Provincia;
        if ($Puerta !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Puerta = $Puerta;
        }
        $this->Sigla = $Sigla;
        $this->validateLevel('request');
    }
}
