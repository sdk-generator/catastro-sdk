<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico;

use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Bi\{Debi, Idbi};
use \SDKRuntime\Models\DTO;

final class Bi extends DTO
{
    public Debi $debi;

    public Idbi $idbi;

    public string $ldt;
}
