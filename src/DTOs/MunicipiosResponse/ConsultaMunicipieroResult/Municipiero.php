<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult;

use \CatastroSDK\Collections\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\Muni;
use \SDKRuntime\Models\DTO;

final class Municipiero extends DTO
{
    public Muni $muni;
}
