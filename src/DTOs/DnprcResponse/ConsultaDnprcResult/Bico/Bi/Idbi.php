<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Bi;

use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Bi\Idbi\Rc;
use \SDKRuntime\Models\DTO;

final class Idbi extends DTO
{
    public string $cn;

    public Rc $rc;
}
