<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ObtenerNumereroCodigosQuery extends QueryParams
{
    public string $CodigoMunicipio;

    public string $CodigoMunicipioINE;

    public string $CodigoProvincia;

    public string $CodigoVia;

    public string $Numero;
}
