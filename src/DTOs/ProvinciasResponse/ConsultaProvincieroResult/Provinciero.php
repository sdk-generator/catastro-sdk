<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult;

use \CatastroSDK\Collections\ProvinciasResponseConsultaProvincieroResultProvincieroProv;
use \SDKRuntime\Models\DTO;

final class Provinciero extends DTO
{
    public ProvinciasResponseConsultaProvincieroResultProvincieroProv $prov;
}
