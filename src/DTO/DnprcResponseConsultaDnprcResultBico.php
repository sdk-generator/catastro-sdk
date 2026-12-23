<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \CatastroSDK\Collections\DnprcResponseConsultaDnprcResultBicoLcons;
use \SDKRuntime\Models\DTO;

final class DnprcResponseConsultaDnprcResultBico extends DTO
{
    public DnprcResponseConsultaDnprcResultBicoBi $bi;

    public DnprcResponseConsultaDnprcResultBicoLcons $lcons;
}
