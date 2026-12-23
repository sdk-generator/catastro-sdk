<?php
declare(strict_types=1);

namespace CatastroSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class ConsultaDnprcQuery extends QueryParams
{
    #[Required, Length(max: 20)]
    public string $RefCat;
}
