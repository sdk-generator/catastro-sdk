<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult;

use \CatastroSDK\Collections\DnprcResponse\ConsultaDnprcResult\Bico\Lcons;
use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Bi;
use \SDKRuntime\Models\DTO;

final class Bico extends DTO
{
    public Bi $bi;

    public Lcons $lcons;
}
