<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ConsultaDnplocCodigosQuery extends QueryParams
{
    public string $Bloque;

    public string $CodigoMunicipio;

    public string $CodigoMunicipioINE;

    public string $CodigoProvincia;

    public string $CodigoVia;

    public string $Escalera;

    public string $Numero;

    public string $Planta;

    public string $Puerta;
}
