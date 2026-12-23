<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DnprcResponseConsultaDnprcResultBicoBiIdbi extends DTO
{
    public string $cn;

    public DnprcResponseConsultaDnprcResultBicoBiIdbiRc $rc;
}
