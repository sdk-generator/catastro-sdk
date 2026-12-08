<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPRCCodigos;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'CodigoMunicipio' => 'CodigoMunicipio',
            'CodigoMunicipioINE' => 'CodigoMunicipioINE',
            'CodigoProvincia' => 'CodigoProvincia',
            'RefCat' => 'RefCat',
        ],
    ];

    public ?string $CodigoMunicipio;
    public ?string $CodigoMunicipioINE;
    public ?string $CodigoProvincia;
    public ?string $RefCat;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipio = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoMunicipioINE = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $CodigoProvincia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $RefCat = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($RefCat !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->RefCat = $RefCat;
        }
        $this->validateLevel('request');
    }
}
