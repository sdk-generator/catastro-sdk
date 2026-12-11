<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ObtenerCallejero;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Municipio',
        'Provincia',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $Municipio;
    public ?string $NomVia;
    public string $Provincia;
    public ?string $TipoVia;

    public function __construct(string $Municipio, string $Provincia, string|null|\SDKGenerator\Runtime\Omitted $NomVia = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $TipoVia = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->Municipio = $Municipio;
        if ($NomVia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->NomVia = $NomVia;
        }
        $this->Provincia = $Provincia;
        if ($TipoVia !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->TipoVia = $TipoVia;
        }
        $this->validateLevel('request');
    }
}
