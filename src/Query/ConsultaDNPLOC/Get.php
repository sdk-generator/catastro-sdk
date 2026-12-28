<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ConsultaDNPLOC;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $Bloque;

    #[Required]
    public string $Calle;

    public string $Escalera;

    #[Required]
    public string $Municipio;

    public string $Numero;

    public string $Planta;

    #[Required]
    public string $Provincia;

    public string $Puerta;

    #[Required]
    public string $Sigla;
}
