<?php
declare(strict_types=1);

namespace CatastroSDK\Collections\ProvinciasResponse\ConsultaProvincieroResult\Provinciero;

use \CatastroSDK\DTOs\ProvinciasResponse\ConsultaProvincieroResult\Provinciero\Prov\Item;
use \TypedArray\TypedCollection;

final class Prov extends TypedCollection
{
    protected Item $type;
}
