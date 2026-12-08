<?php

declare(strict_types=1);

namespace CatastroSDK\Params\Query\ConsultaDNPRC;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'RefCat',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'RefCat' => 'RefCat',
        ],
    ];

    protected const array VALIDATION = [
        'RefCat' => [
            'maxLength' => 20,
        ],
    ];

    public string $RefCat {
        set {
            $this->assigning('RefCat', $value);
            $this->RefCat = $value;
        }
    }

    public function __construct(string $RefCat)
    {
        $this->RefCat = $RefCat;
        $this->validateLevel('request');
    }
}
