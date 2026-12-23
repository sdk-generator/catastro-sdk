<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ObtenerMunicipiosQuery extends QueryParams
{
    public string $Municipio;

    #[Required]
    public string $Provincia;
}
