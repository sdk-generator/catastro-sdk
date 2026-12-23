<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult;

use \CatastroSDK\Collections\MunicipiosResponseConsultaMunicipieroResultLerrErr;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Lerr extends DTO
{
    #[Required]
    public MunicipiosResponseConsultaMunicipieroResultLerrErr $err;
}
