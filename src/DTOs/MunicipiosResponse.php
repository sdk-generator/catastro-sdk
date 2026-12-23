<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs;

use \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult;
use \SDKRuntime\Models\DTO;

final class MunicipiosResponse extends DTO
{
    public ConsultaMunicipieroResult $consulta_municipieroResult;
}
