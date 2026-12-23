<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \CatastroSDK\Collections\DnprcResponseConsultaDnprcResultLerr;
use \SDKRuntime\Models\DTO;

final class DnprcResponseConsultaDnprcResult extends DTO
{
    public DnprcResponseConsultaDnprcResultBico $bico;

    public Control $control;

    public DnprcResponseConsultaDnprcResultLerr $lerr;
}
