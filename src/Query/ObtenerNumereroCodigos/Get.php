<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ObtenerNumereroCodigos;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $CodigoMunicipio;

    public string $CodigoMunicipioINE;

    public string $CodigoProvincia;

    public string $CodigoVia;

    public string $Numero;
}
