<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class ConsultaCpmrcQuery extends QueryParams
{
    public string $Municipio;

    public string $Provincia;

    #[Required, Length(max: 20)]
    public string $RefCat;

    #[Required]
    public string $SRS;
}
