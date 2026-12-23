<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DnprcResponseConsultaDnprcResultBicoBi extends DTO
{
    public DnprcResponseConsultaDnprcResultBicoBiDebi $debi;

    public DnprcResponseConsultaDnprcResultBicoBiIdbi $idbi;

    public string $ldt;
}
