<?php

declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse;

final class MunicipieroResultDTO extends \SDKGenerator\Runtime\DTO
{
    public \CatastroSDK\DTOs\Control $control;
    public \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\LerrDTO $lerr;
    public \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\MunicipieroDTO $municipiero;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'control' => $value instanceof \stdClass ? $this->control = new \CatastroSDK\DTOs\Control($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
