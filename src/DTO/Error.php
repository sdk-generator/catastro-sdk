<?php
declare(strict_types=1);

namespace CatastroSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public string $cod;

    public string $des;
}
