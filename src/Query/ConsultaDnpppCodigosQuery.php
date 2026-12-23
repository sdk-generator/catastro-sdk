<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ConsultaDnpppCodigosQuery extends QueryParams
{
    public string $CodigoMunicipio;

    public string $CodigoMunicipioINE;

    public string $CodigoProvincia;

    public string $Parcela;

    public string $Poligono;
}
