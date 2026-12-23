<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\Muni;

use \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\Muni\Item\Loine;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Loine $loine;

    public string $nm;
}
