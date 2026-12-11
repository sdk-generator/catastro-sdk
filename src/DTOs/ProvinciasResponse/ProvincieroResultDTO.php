<?php

declare(strict_types=1);

namespace CatastroSDK\DTOs\ProvinciasResponse;

final class ProvincieroResultDTO extends \SDKGenerator\Runtime\DTO
{
    public \CatastroSDK\DTOs\Control $control;
    public \CatastroSDK\Collections\ErrorArray $lerr;
    public \CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult\ProvincieroDTO $provinciero;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'control' => $value instanceof \stdClass ? $this->control = new \CatastroSDK\DTOs\Control($value) : parent::assignMember($name, $value),
            'lerr' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lerr = new \CatastroSDK\Collections\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \CatastroSDK\DTOs\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
