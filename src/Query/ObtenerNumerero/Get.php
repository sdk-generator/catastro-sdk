<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ObtenerNumerero;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $Municipio;

    #[Required]
    public string $NomVia;

    public string $Numero;

    #[Required]
    public string $Provincia;

    #[Required]
    public string $TipoVia;
}
