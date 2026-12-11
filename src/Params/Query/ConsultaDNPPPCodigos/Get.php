<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPPPCodigos;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $CodigoMunicipio;
    public ?string $CodigoMunicipioINE;
    public ?string $CodigoProvincia;
    public ?string $Parcela;
    public ?string $Poligono;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipio = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipioINE = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoProvincia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Parcela = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Poligono = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($CodigoMunicipio !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoMunicipio = $CodigoMunicipio;
        }
        if ($CodigoMunicipioINE !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoMunicipioINE = $CodigoMunicipioINE;
        }
        if ($CodigoProvincia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoProvincia = $CodigoProvincia;
        }
        if ($Parcela !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Parcela = $Parcela;
        }
        if ($Poligono !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Poligono = $Poligono;
        }
        $this->validateLevel('request');
    }
}
