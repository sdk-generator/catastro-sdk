<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult;

use \CatastroSDK\Collections\ProvinciasResponse\ConsultaProvincieroResult\Provinciero\Prov;
use \SDKRuntime\Models\DTO;

final class Provinciero extends DTO
{
    public Prov $prov;
}
