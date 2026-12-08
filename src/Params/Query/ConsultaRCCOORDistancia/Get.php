<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaRCCOORDistancia;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'CoorX',
        'CoorY',
        'SRS',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'CoorX' => 'CoorX',
            'CoorY' => 'CoorY',
            'SRS' => 'SRS',
        ],
    ];

    public string $CoorX;
    public string $CoorY;
    public string $SRS;

    public function __construct(string $CoorX, string $CoorY, string $SRS)
    {
        $this->CoorX = $CoorX;
        $this->CoorY = $CoorY;
        $this->SRS = $SRS;
        $this->validateLevel('request');
    }
}
