<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MunicipiosResponseConsultaMunicipieroResult extends DTO
{
    public Control $control;

    public MunicipiosResponseConsultaMunicipieroResultLerr $lerr;

    public MunicipiosResponseConsultaMunicipieroResultMunicipiero $municipiero;
}
