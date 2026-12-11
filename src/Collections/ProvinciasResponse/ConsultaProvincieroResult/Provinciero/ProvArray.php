<?php

declare(strict_types=1);

namespace CatastroSDK\Collections\ProvinciasResponse\ConsultaProvincieroResult\Provinciero;

/** @extends \TypedArray\TypedArray<\CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult\Provinciero\ProvDTO> */
final class ProvArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult\Provinciero\ProvDTO::class;
}
