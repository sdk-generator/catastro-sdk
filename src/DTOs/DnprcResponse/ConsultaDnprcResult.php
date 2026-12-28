<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\DnprcResponse;

use \CatastroSDK\Collections\ErrorArray;
use \CatastroSDK\DTOs\Control;
use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico;
use \SDKRuntime\Models\DTO;

final class ConsultaDnprcResult extends DTO
{
    public Bico $bico;

    public Control $control;

    public ErrorArray $lerr;
}
