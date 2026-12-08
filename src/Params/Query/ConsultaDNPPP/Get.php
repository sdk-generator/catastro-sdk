<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPPP;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'Municipio',
        'Parcela',
        'Poligono',
        'Provincia',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'Municipio' => 'Municipio',
            'Parcela' => 'Parcela',
            'Poligono' => 'Poligono',
            'Provincia' => 'Provincia',
        ],
    ];

    public string $Municipio;
    public string $Parcela;
    public string $Poligono;
    public string $Provincia;

    public function __construct(string $Municipio, string $Parcela, string $Poligono, string $Provincia)
    {
        $this->Municipio = $Municipio;
        $this->Parcela = $Parcela;
        $this->Poligono = $Poligono;
        $this->Provincia = $Provincia;
        $this->validateLevel('request');
    }
}
