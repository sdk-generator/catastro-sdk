<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\ProvinciasResponse;

use \CatastroSDK\Collections\ProvinciasResponseConsultaProvincieroResultLerr;
use \CatastroSDK\DTOs\Control;
use \CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult\Provinciero;
use \SDKRuntime\Models\DTO;

final class ConsultaProvincieroResult extends DTO
{
    public Control $control;

    public ProvinciasResponseConsultaProvincieroResultLerr $lerr;

    public Provinciero $provinciero;
}
