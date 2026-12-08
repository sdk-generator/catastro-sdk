<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ObtenerCallejeroCodigos;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CodigoMunicipio' => 'CodigoMunicipio',
            'CodigoMunicipioINE' => 'CodigoMunicipioINE',
            'CodigoProvincia' => 'CodigoProvincia',
            'CodigoVia' => 'CodigoVia',
        ],
    ];

    public ?string $CodigoMunicipio;
    public ?string $CodigoMunicipioINE;
    public ?string $CodigoProvincia;
    public ?string $CodigoVia;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipio = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipioINE = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoProvincia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoVia = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($CodigoVia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->CodigoVia = $CodigoVia;
        }
        $this->validateLevel('request');
    }
}
