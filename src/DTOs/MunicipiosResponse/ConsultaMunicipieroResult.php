<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse;

use \CatastroSDK\DTOs\Control;
use \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\{Lerr, Municipiero};
use \SDKRuntime\Models\DTO;

final class ConsultaMunicipieroResult extends DTO
{
    public Control $control;

    public Lerr $lerr;

    public Municipiero $municipiero;
}
