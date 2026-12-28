<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ObtenerCallejero;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $Municipio;

    public string $NomVia;

    #[Required]
    public string $Provincia;

    public string $TipoVia;
}
