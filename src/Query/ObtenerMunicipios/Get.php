<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ObtenerMunicipios;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Municipio;

    #[Required]
    public string $Provincia;
}
