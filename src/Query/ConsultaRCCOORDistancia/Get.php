<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ConsultaRCCOORDistancia;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $CoorX;

    #[Required]
    public string $CoorY;

    #[Required]
    public string $SRS;
}
