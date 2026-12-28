<?php
declare(strict_types=1);

namespace CatastroSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Control extends DTO
{
    public int $cucons;

    public int $cudnp;

    public int $cuerr;

    public int $cumun;

    public int $cuprov;
}
