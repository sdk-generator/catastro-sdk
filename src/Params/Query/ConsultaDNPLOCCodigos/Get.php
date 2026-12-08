<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPLOCCodigos;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'Bloque' => 'Bloque',
            'CodigoMunicipio' => 'CodigoMunicipio',
            'CodigoMunicipioINE' => 'CodigoMunicipioINE',
            'CodigoProvincia' => 'CodigoProvincia',
            'CodigoVia' => 'CodigoVia',
            'Escalera' => 'Escalera',
            'Numero' => 'Numero',
            'Planta' => 'Planta',
            'Puerta' => 'Puerta',
        ],
    ];

    public ?string $Bloque;
    public ?string $CodigoMunicipio;
    public ?string $CodigoMunicipioINE;
    public ?string $CodigoProvincia;
    public ?string $CodigoVia;
    public ?string $Escalera;
    public ?string $Numero;
    public ?string $Planta;
    public ?string $Puerta;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Bloque = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipio = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipioINE = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoProvincia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoVia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Escalera = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Numero = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Planta = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Puerta = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Bloque !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Bloque = $Bloque;
        }
        if ($CodigoMunicipio !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoMunicipio = $CodigoMunicipio;
        }
        if ($CodigoMunicipioINE !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoMunicipioINE = $CodigoMunicipioINE;
        }
        if ($CodigoProvincia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoProvincia = $CodigoProvincia;
        }
        if ($CodigoVia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoVia = $CodigoVia;
        }
        if ($Escalera !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Escalera = $Escalera;
        }
        if ($Numero !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Numero = $Numero;
        }
        if ($Planta !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Planta = $Planta;
        }
        if ($Puerta !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Puerta = $Puerta;
        }
        $this->validateLevel('request');
    }
}
