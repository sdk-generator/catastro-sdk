<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs;

use \CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult;
use \SDKRuntime\Models\DTO;

final class ProvinciasResponse extends DTO
{
    public ConsultaProvincieroResult $consulta_provincieroResult;
}
