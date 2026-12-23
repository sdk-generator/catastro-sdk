<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \CatastroSDK\Collections\ProvinciasResponseConsultaProvincieroResultLerr;
use \SDKRuntime\Models\DTO;

final class ProvinciasResponseConsultaProvincieroResult extends DTO
{
    public Control $control;

    public ProvinciasResponseConsultaProvincieroResultLerr $lerr;

    public ProvinciasResponseConsultaProvincieroResultProvinciero $provinciero;
}
