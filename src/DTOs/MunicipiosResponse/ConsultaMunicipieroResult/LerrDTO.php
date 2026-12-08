<?php

declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult;

final class LerrDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'err',
    ];

    public \CatastroSDK\Collections\DnprcResponse\ConsultaDnprcResult\LerrCollection $err;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'err' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->err = new \CatastroSDK\Collections\DnprcResponse\ConsultaDnprcResult\LerrCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CatastroSDK\DTOs\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
