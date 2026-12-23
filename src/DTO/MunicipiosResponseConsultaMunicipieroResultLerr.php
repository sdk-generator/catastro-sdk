<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \CatastroSDK\Collections\MunicipiosResponseConsultaMunicipieroResultLerrErr;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MunicipiosResponseConsultaMunicipieroResultLerr extends DTO
{
    #[Required]
    public MunicipiosResponseConsultaMunicipieroResultLerrErr $err;
}
