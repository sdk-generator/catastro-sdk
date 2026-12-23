<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ConsultaDnpppQuery extends QueryParams
{
    #[Required]
    public string $Municipio;

    #[Required]
    public string $Parcela;

    #[Required]
    public string $Poligono;

    #[Required]
    public string $Provincia;
}
