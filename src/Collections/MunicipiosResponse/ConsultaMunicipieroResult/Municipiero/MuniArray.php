<?php

declare(strict_types=1);

namespace CatastroSDK\Collections\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero;

/** @extends \TypedArray\TypedArray<\CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\MuniDTO> */
final class MuniArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\MuniDTO::class;
}
