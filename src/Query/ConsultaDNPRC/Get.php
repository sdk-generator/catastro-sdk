<?php
declare(strict_types=1);

namespace CatastroSDK\Query\ConsultaDNPRC;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required, Length(max: 20)]
    public string $RefCat;
}
