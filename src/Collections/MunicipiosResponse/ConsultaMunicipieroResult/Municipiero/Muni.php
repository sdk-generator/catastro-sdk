<?php
declare(strict_types=1);

namespace CatastroSDK\Collections\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero;

use \CatastroSDK\DTOs\MunicipiosResponse\ConsultaMunicipieroResult\Municipiero\Muni\Item;
use \TypedArray\TypedCollection;

final class Muni extends TypedCollection
{
    protected Item $type;
}
