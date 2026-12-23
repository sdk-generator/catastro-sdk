<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ObtenerCallejeroQuery extends QueryParams
{
    #[Required]
    public string $Municipio;

    public string $NomVia;

    #[Required]
    public string $Provincia;

    public string $TipoVia;
}
