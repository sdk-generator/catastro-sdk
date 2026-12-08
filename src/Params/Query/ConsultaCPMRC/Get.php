<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaCPMRC;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'RefCat',
        'SRS',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Municipio' => 'Municipio',
            'Provincia' => 'Provincia',
            'RefCat' => 'RefCat',
            'SRS' => 'SRS',
        ],
    ];

    protected const array VALIDATION = [
        'RefCat' => [
            'maxLength' => 20,
        ],
    ];

    public ?string $Municipio;
    public ?string $Provincia;
    public string $RefCat {
        set {
            $this->assigning('RefCat', $value);
            $this->RefCat = $value;
        }
    }
    public string $SRS;

    public function __construct(string $RefCat, string $SRS, string|null|\SDKGenerator\Runtime\Omitted $Municipio = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $Provincia = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Municipio !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Municipio = $Municipio;
        }
        if ($Provincia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Provincia = $Provincia;
        }
        $this->RefCat = $RefCat;
        $this->SRS = $SRS;
        $this->validateLevel('request');
    }
}
