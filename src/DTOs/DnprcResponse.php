<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs;

use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult;
use \SDKRuntime\Models\DTO;

final class DnprcResponse extends DTO
{
    public ConsultaDnprcResult $consulta_dnprcResult;
}
