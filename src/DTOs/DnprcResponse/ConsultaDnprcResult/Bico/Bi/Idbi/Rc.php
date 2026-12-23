<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Bi\Idbi;

use \SDKRuntime\Models\DTO;

final class Rc extends DTO
{
    public string $car;

    public string $cc1;

    public string $cc2;

    public string $pc1;

    public string $pc2;
}
